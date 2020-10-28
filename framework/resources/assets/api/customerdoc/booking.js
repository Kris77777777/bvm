/**
 * @api {get} /api/customer/booking/list List Booking
 * @apiVersion 1.0.0
 * @apiName ListBooking
 * @apiGroup Booking
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {string} [status]        Status = 'pending'|'confirmed'|'completed'|'canceled'|'customer_canceled'
 * @apiParam {integer} [offset]      Offset
 * @apiParam {integer} [limit]       Limit
 * @apiParam {string} [sort]         Sort. eg. order=updated_at
 * @apiParam {string} [order]        Order. eg. sort=asc|desc
 * @apiParam {string} [from_date]    Filter   . eg. from_date=2020-08-05
 * @apiParam {string} [to_date]      Filter. eg. to_date=2020-10-09
 *
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": [
        {
            "id": 3,
            "status": "pending",
            "expected_delivery_at": "2020-06-22 15:14:03",
            "booked_at": "2020-06-22 15:14:05",
            "booking_code": "# 000003",
            "products": [
                {
                    "id": 1,
                    "name": "Risa Quinn",
                    "image": "http://bvm-dev.test/uploads/f1c68734-b94b-42ba-9df3-7275076fb5ae.jpg",
                    "amount": 10000
                },
                {
                    "id": 2,
                    "name": "Risa Quinn 1",
                    "image": "http://bvm-dev.test/uploads/f1c68734-b94b-42ba-9df3-7275076fb5ae.jpg",
                    "amount": 15000
                }
            ]
        }
    ]
}
 */

 /**
  * @api {get} /api/customer/booking/generate_pdf  Generate PDF Booking
  * @apiVersion 1.0.0
  * @apiName Generate PDF Booking
  * @apiGroup Booking
  *
  * @apiParam {string} [status]        Status = 'pending'|'confirmed'|'completed'|'canceled'|'customer_canceled'
  * @apiHeader {String} Authorize    Authorize token for requesting API.
  * @apiHeader {String} Auth         Authentication token for requesting API.
  *
  * @apiParam {string} [from_date]    Filter   . eg. from_date=2020-08-05
  * @apiParam {string} [to_date]      Filter. eg. to_date=2020-10-09
  *
  *
  * @apiSuccessExample  Response (example):
  HTTP/1.1 200 Success Request
 {
        Get pdf file
 }
  */

/**
 * @api {get} /api/customer/booking/show/{id} Show Booking
 * @apiVersion 1.0.0
 * @apiName ShowBooking
 * @apiGroup Booking
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {integer} id      ID
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": {
        "id": 7,
        "status": "completed",
        "expected_delivery_at": "2020-07-30 13:49:15",
        "booked_at": "2020-07-17 13:49:31",
        "booking_code": "# 000007",
        "orders": [
            {
                "id": 5,
                "status": "completed",
                "product": "pro1",
                "product_amount": "2500.00",
                "product_image": "http://bvm.test/uploads/f1c68734-b94b-42ba-9df3-7275076fb5ae.jpg",
                "station": "station name",
                "driver": "s dsfa",
                "driver_phone_number": "1234561",
                "vehicle_type": "truck",
                "license_plate": "Alias reprehenderit",
                "vehicle_capacity": 15000,
                "delivery_status": "completed",
                "waiting_date": "2020-07-17 13:54:48",
                "start_date": "2020-10-27 14:48:41",
                "approaching_date": "2020-10-27 15:18:25",
                "arrive_date": "2020-10-27 15:18:31",
                "discharge_date": "2020-10-27 15:18:38",
                "finish_date": "2020-10-27 15:18:45"
            },
            {
                "id": 9,
                "status": "completed",
                "product": "pro2",
                "product_amount": "500.00",
                "product_image": "http://bvm.test/uploads/f1c68734-b94b-42ba-9df3-7275076fb5ae.jpg",
                "station": "station name",
                "driver": "s dsfa",
                "driver_phone_number": "1234561",
                "vehicle_type": "truck",
                "license_plate": "Alias reprehenderit",
                "vehicle_capacity": 15000,
                "delivery_status": "completed",
                "waiting_date": "2020-07-17 13:54:48",
                "start_date": "2020-10-27 14:48:41",
                "approaching_date": "2020-10-27 15:18:25",
                "arrive_date": "2020-10-27 15:18:31",
                "discharge_date": "2020-10-27 15:18:38",
                "finish_date": "2020-10-27 15:18:45"
            }
        ]
    }
}
 */


/**
 * @api {get} /api/customer/booking/order/{id}/detail Show Order Detail
 * @apiVersion 1.0.0
 * @apiName Show Order Detail in Booking
 * @apiGroup Booking
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {integer} id      ID of order in booking detail
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": {
        "id": 5,
        "seal_number": "23",
        "warehouse_export_card": "32",
        "customer_code": "s34",
        "location": "station name",
        "delivery_date": "2020-07-07 13:54:34",
        "driver": "s dsfa",
        "driver_phone_number": "1234561",
        "license_plate": "Alias reprehenderit",
        "vehicle_type": "truck",
        "vehicle_capacity": 15000,
        "product": "pro1",
        "product_image": "http://bvm.test/uploads/f1c68734-b94b-42ba-9df3-7275076fb5ae.jpg",
        "product_amount": "2500.00"
    }
}
 */

