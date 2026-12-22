<?php
declare(strict_types=1);

final class Validator
{
    /**
     * @param array<string, mixed> $input
     * @return array{0: array<string, mixed>, 1: array<string, string>}
     */
    public static function task(array $input, int $userId): array
    {
        $errors = [];
        $title = trim((string) ($input['title'] ?? ''));
        $description = trim((string) ($input['description'] ?? ''));
        $categoryId = (int) ($input['category_id'] ?? 0);
        $priorityId = (int) ($input['priority_id'] ?? 0);
        $statusId = (int) ($input['status_id'] ?? 0);
        $folderRaw = trim((string) ($input['folder_id'] ?? ''));
        $folderId = $folderRaw === '' ? null : (int) $folderRaw;
        $dueRaw = trim((string) ($input['due_date'] ?? ''));
        $tagIds = array_map('intval', (array) ($input['tag_ids'] ?? []));
        $newTags = trim((string) ($input['new_tags'] ?? ''));

        if ($title === '') {
            $errors['title'] = 'Title is required.';
        } elseif (mb_strlen($title) > 120) {
            $errors['title'] = 'Title must be 120 characters or fewer.';
        }

        if (mb_strlen($description) > 500) {
            $errors['description'] = 'Description must be 500 characters or fewer.';
        }

        if (!Category::findForUser($categoryId, $userId)) {
            $errors['category_id'] = 'Choose a valid category.';
        }
        if (!Priority::find($priorityId)) {
            $errors['priority_id'] = 'Priority is required.';
        }
        if (!Status::find($statusId)) {
            $errors['status_id'] = 'Status is required.';
        }
        if ($folderId !== null) {
            $folder = Folder::find($folderId);
            if (!$folder || $folder->userId !== $userId) {
                $errors['folder_id'] = 'Choose a valid folder.';
            }
        }

        $dueDate = null;
        if ($dueRaw !== '') {
            $parsed = DateTime::createFromFormat('Y-m-d\TH:i', $dueRaw)
                ?: DateTime::createFromFormat('Y-m-d H:i:s', $dueRaw);
            if (!$parsed) {
                $errors['due_date'] = 'Due date must be a valid date and time.';
            } else {
                $dueDate = $parsed->format('Y-m-d H:i:s');
            }
        }

        $validTagIds = [];
        foreach ($tagIds as $tagId) {
            if ($tagId > 0 && Tag::findForUser($tagId, $userId)) {
                $validTagIds[] = $tagId;
            }
        }

        if ($newTags !== '') {
            foreach (preg_split('/,/', $newTags) ?: [] as $name) {
                $name = trim($name);
                if ($name === '') {
                    continue;
                }
                if (mb_strlen($name) > 50) {
                    $errors['new_tags'] = 'Each tag must be 50 characters or fewer.';
                    break;
                }
                $validTagIds[] = Tag::findOrCreate($name, $userId)->id;
            }
        }

        $status = Status::find($statusId);
        $completedAt = ($status && $status->name === 'Completed') ? date('Y-m-d H:i:s') : null;

        $data = [
            'title' => $title,
            'description' => $description === '' ? null : $description,
            'categoryId' => $categoryId,
            'priorityId' => $priorityId,
            'statusId' => $statusId,
            'folderId' => $folderId,
            'dueDate' => $dueDate,
            'completedAt' => $completedAt,
            'tagIds' => array_values(array_unique($validTagIds)),
            'userId' => $userId,
        ];

        return [$data, $errors];
    }

    public static function label(string $value, int $max, string $field): array
    {
        $value = trim($value);
        $errors = [];
        if ($value === '') {
            $errors[$field] = 'This field is required.';
        } elseif (mb_strlen($value) > $max) {
            $errors[$field] = "Use $max characters or fewer.";
        }

        return [$value, $errors];
    }
}
