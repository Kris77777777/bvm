/**
 * @api {get} /api/customer/vehicle/suggestion?customer_location_id=1 List Suggestion Vehicle
 * @apiVersion 1.0.0
 * @apiName ListSuggestionVehicle
 * @apiGroup Vehicle
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {integer} customer_location_id      Customer Location ID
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

/**
 * @api {get} /api/customer/vehicle/suggestion/show/{id} Show Suggestion Vehicle
 * @apiVersion 1.0.0
 * @apiName ShowSuggestionVehicle
 * @apiGroup Vehicle
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {integer} id      Driver ID
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": {
        "driver_id": 1,
        "license_plate": "9191bh",
        "total": 15000,
        "available": "5000.00",
        "available_compartments": [
            {
                "id": 3,
                "name": "Compartment 3",
                "amount": "5000.00"
            }
        ]
    }
}
 */