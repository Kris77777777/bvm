/**
 * @api {get} /api/customer/vehicle/suggestion?customer_location_id=1 List Suggestion Vehicle
 * @apiVersion 1.0.0
 * @apiName ListSuggestionVehicle
 * @apiGroup Vehicle
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {string} customer_location_id      Customer Location ID
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": [
        {
            "driver_id": 1,
            "license_plate": "A0001",
            "total": 15000,
            "available": "15000.00"
        }
    ]
}
 */