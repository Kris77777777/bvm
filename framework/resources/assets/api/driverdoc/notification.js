/**
 * @api {get} /api/driver/notification/list List Notification
 * @apiVersion 1.0.0
 * @apiName ListNotification
 * @apiGroup Notification
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": [
        {
            "id": 6,
            "read": true,
            "title_en": "Delivery Notice",
            "title_kh": "Delivery Notice",
            "content_en": "You have been assigned new delivery",
            "content_kh": "You have been assigned new delivery",
            "type": "delivery",
            "type_id": 109,
            "created_at": 1582001437
        },
        {
            "id": 7,
            "read": true,
            "title_en": "Delivery Notice",
            "title_kh": "Delivery Notice",
            "content_en": "Your delivery has been approved",
            "content_kh": "Your delivery has been approved",
            "type": "delivery",
            "type_id": 109,
            "created_at": 1582001437
        }
    ]
}
 */

/**
 * @api {get} /api/driver/notification/read/{id} Read Notification
 * @apiVersion 1.0.0
 * @apiName ReadNotification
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