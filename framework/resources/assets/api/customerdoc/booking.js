/**
 * @api {get} /api/customer/booking/list List Booking
 * @apiVersion 1.0.0
 * @apiName ListBooking
 * @apiGroup Booking
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {string} [search]      Search
 * @apiParam {integer} [offset]      Offset
 * @apiParam {integer} [limit]       Limit
 * @apiParam {string} [sort]         Sort. eg. order=updated_at
 * @apiParam {string} [order]        Order. eg. sort=asc|desc
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": [
        {
            "id": 8,
            "expected_at": "2020-01-16 13:00:00",
            "status": "booked",
            "order_code": "# 000008"
        },
        {
            "id": 7,
            "expected_at": "2020-01-16 13:00:00",
            "status": "booked",
            "order_code": "# 000007"
        },
        {
            "id": 6,
            "expected_at": "2020-01-16 13:00:00",
            "status": "booked",
            "order_code": "# 000006"
        }
    ]
}
 *//**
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
        "id": 8,
        "expected_at": "2020-01-16 13:00:00",
        "status": "booked",
        "booking_at": "2020-01-14 07:42:10",
        "total_quantity": 15000,
        "products": [
            {
                "id": 2,
                "name": "Risa Quinn 1",
                "image": "f1c68734-b94b-42ba-9df3-7275076fb5ae.jpg",
                "code": "Et possimus corpori 1",
                "amount": "5000.00"
            },
            {
                "id": 1,
                "name": "Risa Quinn",
                "image": "f1c68734-b94b-42ba-9df3-7275076fb5ae.jpg",
                "code": "Et possimus corpori",
                "amount": 10000
            }
        ]
    }
}
 */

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
 * @apiParam {text} [note]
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
	],
	"note" : "Testing Booking"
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

/**
 * @api {post} /api/customer/booking/quick Quick Booking
 * @apiVersion 1.0.0
 * @apiName QuickBooking
 * @apiGroup Booking
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {integer} customer_location_id
 * @apiParam {date} expected_date
 * @apiParam {time} expected_time
 * @apiParam {text} [note]
 * @apiParam {array} booking
 * @apiParam {integer} booking[amount]
 *
 * @apiExample {curl} Example usage:
{
	"customer_location_id": 1,
	"expected_date": "2020-01-16",
	"expected_time": "13:00:00",
	"booking": {
		"1": {
			"amount": 10000
		},
		"2": {
			"amount": 5000
		}
	},
	"note" : "Testing Booking"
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