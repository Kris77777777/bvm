/**
 * @api {get} /api/customer/notification/list List Notification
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
            "title_en": "Booking Canceled",
            "title_kh": "Booking Canceled",
            "content_en": "your booking #000102 has been canceled",
            "content_kh": "your booking #000102 has been canceled",
            "type": "booking",
            "type_id": 102,
            "created_at": 1582001437
        },
        {
            "id": 7,
            "read": true,
            "title_en": "Booking Notice",
            "title_kh": "Booking Notice",
            "content_en": "Truck is approaching your's place in $distance KM or $time minutes",
            "content_kh": "Truck is approaching your's place in $distance KM or $time minutes",
            "type": "booking",
            "type_id": 103,
            "created_at": 1582001437
        }
    ]
}
 */

/**
 * @api {get} /api/customer/notification/read/{id} Read Notification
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