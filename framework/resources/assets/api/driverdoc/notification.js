/**
 * @api {get} /api/driver/notification/list 1.List Notification
 * @apiVersion 1.0.0
 * @apiName List Notification
 * @apiGroup Notification
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": {
        "list": [
            {
                "id": 112,
                "read": false,
                "title": "អ្នកទទួលបានការងារ",
                "content": "អ្នកត្រូវបានផ្ដល់ភារកិច្ចដឹកជញ្ជូនទៅកាន់ Nation Road 3",
                "type": "delivery",
                "status": "start_delivery",
                "type_id": 10,
                "created_at": "May Sat 2021 01:09:10"
            },
            {
                "id": 111,
                "read": false,
                "title": "",
                "content": "Nation Road 3",
                "type": "delivery",
                "status": "completed",
                "type_id": 10,
                "created_at": "May Sat 2021 12:51:29"
            }
        ],
        "total": 2
    }
}
 */

/**
 * @api {post} /api/driver/notification/read/{id} 2. Read Notification
 * @apiVersion 1.0.0
 * @apiName Read Notification
 * @apiGroup Notification
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": ""
}
 */

 /**
 * @api {get} /api/driver/notification/count_unread 3. Count unread Notification
 * @apiVersion 1.0.0
 * @apiName Count unread Notification
 * @apiGroup Notification
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": 1
}
 */
