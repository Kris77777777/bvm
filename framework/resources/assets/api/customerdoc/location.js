/**
 * @api {get} /api/customer/location/list  List Location
 * @apiVersion 1.0.0
 * @apiName ListLocation
 * @apiGroup Location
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
            "id": 3,
            "address": "Odit explicabo Dolo",
            "province": "Odit explicabo Dolo"
        },
        {
            "id": 2,
            "address": "Testing 1",
            "province": "Testing 1"
        },
        {
            "id": 1,
            "address": "Testing",
            "province": "Testing"
        }
    ]
}
 */