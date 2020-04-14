/**
 * @api {get} /api/driver/prepare_delivery/list List Prepare Delivery
 * @apiVersion 1.0.0
 * @apiName ListPrepareDelivery
 * @apiGroup PrepareDelivery
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {integer} status      Status eg: pending|delivery|coming_up|completed
 * @apiParam {integer} [offset]      Offset of list driver
 * @apiParam {integer} [limit]       Limit of list driver
 * @apiParam {string} [sort]         Sort of list driver. eg. order=updated_at
 * @apiParam {string} [order]        Order of list driver. eg. sort=asc|desc
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": [
        {
            "id": 12,
            "bookings_count": 1,
            "status": "preparation",
            "direction": "Test",
            "delivery_date": "2020-03-20 04:08:42",
            "expected_date": "2020-03-20 04:08:42",
            "created_at": "2020-03-20 04:08:57"
        }
    ]
}
 */

/**
 * @api {get} /api/driver/prepare_delivery/show/{id} Show Prepare Delivery
 * @apiVersion 1.0.0
 * @apiName ShowPrepareDelivery
 * @apiGroup PrepareDelivery
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": {
        "id": 12,
        "status": "preparation",
        "direction": "Test",
        "delivery_date": "2020-03-20 04:08:42",
        "expected_date": "2020-03-20 04:08:42",
        "created_at": "2020-03-20 04:08:57",
        "more_data": [
            {
                "amount": "10000.00",
                "compartment_name": "Compartment 1",
                "customer_location": {
                    "id": 2,
                    "latitude": "11.54898933",
                    "longitude": "104.83924571",
                    "province": "Voluptatem quis et q",
                    "district": "Voluptatibus molesti",
                    "commune": "Iure rerum blanditii",
                    "village": "Delectus autem ut q",
                    "home_number": "876"
                },
                "customer": {
                    "id": 1,
                    "name": "Alexa Jones",
                    "phone_number": "0966523286",
                    "customer_image": "http://bvm-dev.test/uploads/f57f6653-b271-4a07-af16-080ebf4ab1da.png"
                },
                "product": {
                    "id": 1,
                    "name": "Risa Quinn",
                    "image": "http://bvm-dev.test/uploads/f1c68734-b94b-42ba-9df3-7275076fb5ae.jpg"
                }
            }
        ],
        "total": 10000
    }
}
 */

/**
 * @api {post} /api/driver/prepare_delivery/start/{id} Start Prepare Delivery
 * @apiVersion 1.0.0
 * @apiName StartPrepareDelivery
 * @apiGroup PrepareDelivery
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