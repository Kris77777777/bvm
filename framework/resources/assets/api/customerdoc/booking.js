/**
 * @api {post} /api/customer/booking/truck Booking Truck
 * @apiVersion 1.0.0
 * @apiName BookingTruck
 * @apiGroup Booking
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {integer} customer_location_id
 * @apiParam {integer} driver_id
 * @apiParam {date} expected_date
 * @apiParam {time} expected_time
 * @apiParam {array} booking
 * @apiParam {integer} booking[product_id]
 * @apiParam {integer} booking[compartment_id]
 *
 * @apiExample {curl} Example usage:
{
	"customer_location_id": 1,
	"driver_id": 1,
	"expected_date": "2020-01-16",
	"expected_time": "13:00:00",
	"booking": [
		{
			"product_id": 1,
			"compartment_id": 2
		},
		{
			"product_id": 1,
			"compartment_id": 1
		}
	]
}
 *
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": {
        "booking_id": 8
    }
}
 */