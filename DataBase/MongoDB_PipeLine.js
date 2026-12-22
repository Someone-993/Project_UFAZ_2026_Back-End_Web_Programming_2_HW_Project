db.tasks.aggregate(
[
  {
    '$lookup': {
      'from': 'users', 
      'localField': 'idUser', 
      'foreignField': 'idUser', 
      'as': 'resultUser'
    }
  }, {
    '$unwind': {
      'path': '$resultUser'
    }
  }, {
    '$lookup': {
      'from': 'priorities', 
      'localField': 'idPriority', 
      'foreignField': 'idPriority', 
      'as': 'resultPriority'
    }
  }, {
    '$unwind': {
      'path': '$resultPriority'
    }
  }, {
    '$lookup': {
      'from': 'statuses', 
      'localField': 'idStatus', 
      'foreignField': 'idStatus', 
      'as': 'resultStatus'
    }
  }, {
    '$unwind': {
      'path': '$resultStatus'
    }
  }, {
    '$lookup': {
      'from': 'folders', 
      'localField': 'idFolder', 
      'foreignField': 'idFolder', 
      'as': 'resultFolder'
    }
  }, {
    '$unwind': {
      'path': '$resultFolder'
    }
  }, {
    '$lookup': {
      'from': 'tasks_tags', 
      'localField': 'idTask', 
      'foreignField': 'idTask', 
      'as': 'resultTaskTags'
    }
  }, {
    '$unwind': {
      'path': '$resultTaskTags'
    }
  }, {
    '$lookup': {
      'from': 'tags', 
      'localField': 'resultTaskTags.idTag', 
      'foreignField': 'idTag', 
      'as': 'resultTags'
    }
  }, {
    '$unwind': {
      'path': '$resultTags'
    }
  }, {
    '$project': {
      '_id': 0, 
      'idTask': 1, 
      'titleTask': 1, 
      'descriptionTask': 1, 
      'createdAt': 1, 
      'dueDate': 1, 
      'username': '$resultUser.username', 
      'email': '$resultUser.email', 
      'priority': '$resultPriority.namePriority', 
      'status': '$resultStatus.nameStatus', 
      'folder': '$resultFolder.nameFolder', 
      'tag': '$resultTags.nameTag'
    }
  }
])