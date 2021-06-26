/**
 * @api {get} /api/driver/trip_issue/list 1.List issues
 * @apiVersion 1.0.0
 * @apiName List issues
 * @apiGroup Trip Issue
 *
 * @apiUse GetHeader
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": {
        "list": [
            {
                "id": 3,
                "name": "បែកកង់",
                "icon": ""
            },
            {
                "id": 2,
                "name": "សម្រាកតាមផ្លូវ",
                "icon": "http://bvm-dev.me/uploads/2d14aa56-a87f-4574-9643-c284cbb80113.png"
            }
        ],
        "total": 2
    }
}
* @apiUse AuthorizationInvalid
* @apiUse AuthInvalid
 */

/**
 * @api {post} /api/driver/trip_issue/create 2. Create or submit trip issue
 * @apiVersion 1.0.0
 * @apiName Create or submit trip issue
 * @apiGroup Trip Issue
 *
 * @apiUse GetHeader
 *
 * @apiParam {integer} delivery_id          Delivery ID
 * @apiParam {string} trip_issue_id         Trip issue ID
 *
 * @apiExample {curl} Example usage:
{
    "delivery_id": 10,
    "trip_issue_id": 2
}
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": ""
}
* @apiUse AuthorizationInvalid
* @apiUse AuthInvalid
 */