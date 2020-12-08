/**
 * @api {get} /api/driver/delivery/list 1.List Delivery
 * @apiVersion 1.0.0
 * @apiName ListDelivery
 * @apiGroup Delivery
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {integer} status      Status eg: pending|delivery|coming_up|completed
 * @apiParam {integer} [offset]      Offset of list driver
 * @apiParam {integer} [limit]       Limit of list driver
 * @apiParam {string} [sort]         Sort of list driver. eg. order=updated_at
 * @apiParam {string} [order]        Order of list driver. eg. sort=asc|desc
 * @apiParam {string} [is_next_day]      Filter. Boolean True|False
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": [
        {
            "id": 32,
            "status": "confirmed",
            "delivery_date": "2020-12-03 11:41:16",
            "bookings_count": 2,
            "warehouse_export_card": true,
            "customs_card": true,
            "second_driver": "Tith Sereysambath",
            "distance": 0,
            "fuel_commision": 130,
            "money_commision": 200,
            "direction": "Route 3"
        }
    ]
}
 */

/**
 * @api {get} /api/driver/delivery/show/{id} 2.Show Delivery
 * @apiVersion 1.0.0
 * @apiName ShowDelivery
 * @apiGroup Delivery
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": {
        "id": 32,
        "status": "confirmed",
        "direction": "Route 3",
        "delivery_date": "2020-12-03 11:41:16",
        "expected_date": "2020-12-06 11:41:35",
        "created_at": "2020-12-02 11:43:11",
        "order_total": 2,
        "orders": [
            {
                "id": 28,
                "status": "pending",
                "amount": "9000.00",
                "start_date": "2020-12-03 11:31:10",
                "approaching_date": "2020-12-03 11:31:10",
                "arrive_date": "2020-12-03 11:31:10",
                "discharge_date": "2020-12-03 11:31:10",
                "finish_date": "2020-12-03 11:31:10",
                "customer_location": {
                    "id": 67,
                    "latitude": "11.63416252",
                    "longitude": "104.98873582",
                    "province": "កំពង់ចាម",
                    "address": "   កំពង់ចាម"
                },
                "customer": {
                    "id": 20,
                    "name": "chirom yin",
                    "phone_number": "016778899"
                },
                "product": {
                    "id": 2,
                    "name": "DO"
                },
                "compartment": {
                    "id": 11,
                    "name": "Compartment 2",
                    "amount": "9000.00"
                }
            },
            {
                "id": 35,
                "status": "pending",
                "amount": "3000.00",
                "start_date": "2020-12-03 11:31:10",
                "approaching_date": "2020-12-03 11:31:10",
                "arrive_date": "2020-12-03 11:31:10",
                "discharge_date": "2020-12-03 11:31:10",
                "finish_date": "2020-12-03 11:31:10",
                "customer_location": {
                    "id": 67,
                    "latitude": "11.63416252",
                    "longitude": "104.98873582",
                    "province": "កំពង់ចាម",
                    "address": "   កំពង់ចាម"
                },
                "customer": {
                    "id": 20,
                    "name": "chirom yin",
                    "phone_number": "016778899"
                },
                "product": {
                    "id": 3,
                    "name": "EA92"
                },
                "compartment": {
                    "id": 45,
                    "name": "Compartment 2",
                    "amount": "3000.00"
                }
            }
        ]
    }
}
 */

/**
 * @api {post} /api/driver/delivery/start/{id} 3.Start Delivery
 * @apiVersion 1.0.0
 * @apiName StartDelivery
 * @apiGroup Delivery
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
 * @api {post} /api/driver/delivery/return/:delivery_id 4.Return
 * @apiVersion 1.0.0
 * @apiName ReturnDelivery
 * @apiGroup Delivery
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
 * @api {post} /api/driver/delivery/arrive_parking/:delivery_id 5.Arrived parking
 * @apiVersion 1.0.0
 * @apiName ArrivedParkingDelivery
 * @apiGroup Delivery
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