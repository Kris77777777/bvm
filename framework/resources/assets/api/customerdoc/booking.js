/**
 * @api {get} /api/customer/booking/list List Booking
 * @apiVersion 1.0.0
 * @apiName ListBooking
 * @apiGroup Booking
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {string} status        Status = 'pending'|'confirmed'|'completed'|'canceled'|'customer_canceled'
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
  * @api {get} /api/customer/booking/confirm/detail/generate_pdf  PDF Confirmed Booking
  * @apiVersion 1.0.0
  * @apiName ListBooking
  * @apiGroup Booking
  *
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
    * @api {get} /api/customer/booking/cancel/detail/generate_pdf  PDF Confirmed Booking
    * @apiVersion 1.0.0
    * @apiName ListBooking
    * @apiGroup Booking
    *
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
        "note": null,
        "expected_delivery_at": "2020-07-30 13:49:15",
        "booked_at": "2020-07-17 13:49:31",
        "booking_code": "# 000007",
        "orders": [
            {
                "id": 5,
                "status": "completed",
                "note": null,
                "product": "pro1",
                "product_amount": "2500.00",
                "station": "station name",
                "vehicle_type": null,
                "driver": "s dsfa",
                "driver_phone_number": "1234561",
                "license_plate": "Alias reprehenderit",
                "delivery_status": "completed"
            },
            {
                "id": 9,
                "status": "completed",
                "note": null,
                "product": "pro2",
                "product_amount": "500.00",
                "station": "station name",
                "vehicle_type": null,
                "driver": "s dsfa",
                "driver_phone_number": "1234561",
                "license_plate": "Alias reprehenderit",
                "delivery_status": "completed"
            }
        ]
    }
}
 */

/**
 * @api {post} /api/customer/booking/cancel Cancel Booking
 * @apiVersion 1.0.0
 * @apiName CancelBooking
 * @apiGroup Booking
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {integer} booking_id       Booking ID
 *
 * @apiExample {curl} Example usage:
{
    "booking_id": 1
}
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": null
}
 */

/**
 * @api {post} /api/customer/booking/confirm Confirm Booking
 * @apiVersion 1.0.0
 * @apiName ConfirmBooking
 * @apiGroup Booking
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {datetime} expected_delivery_at
 * @apiParam {text} [note]
 * @apiParam {integer} orders.*.location_id
 * @apiParam {integer} orders.*.product_id
 * @apiParam {integer} orders.*.compartment_id
 * @apiParam {integer} [orders.*.note]
 *
 * @apiExample {curl} Example usage:
{
	"expected_delivery_at": "2020-06-19 10:20",
	"note": "testing"
	"orders": [
		{
			"location_id": 1,
			"product_id": 1,
			"compartment_id": 1
            "note": "testing"
        },
		{
			"location_id": 1,
			"product_id": 1,
			"compartment_id": 2
            "note": "testing"
        }
	]
}
 *
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": null
}
 */