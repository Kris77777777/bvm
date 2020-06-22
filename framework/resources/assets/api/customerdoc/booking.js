/**
 * @api {get} /api/customer/booking/list List Booking
 * @apiVersion 1.0.0
 * @apiName ListBooking
 * @apiGroup Booking
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {string} status        Status = 'pending'|'confirmed'|'completed'|'canceled'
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
            "id": 3,
            "status": "pending",
            "expected_delivery_at": "2020-06-22 15:14:03",
            "booked_at": "2020-06-22 15:14:05",
            "order_code": "# 000003",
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
 * @api {get} /api/customer/booking/list_history List History Booking
 * @apiVersion 1.0.0
 * @apiName ListHistoryBooking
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
            "status": "pending",
            "order_code": "# 000008"
        },
        {
            "id": 7,
            "expected_at": "2020-01-16 13:00:00",
            "status": "pending",
            "order_code": "# 000007"
        },
        {
            "id": 6,
            "expected_at": "2020-01-16 13:00:00",
            "status": "pending",
            "order_code": "# 000006"
        }
    ]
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
        "id": 8,
        "expected_at": "2020-01-16 13:00:00",
        "status": "pending",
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
 * @apiParam {text} [note]
 * @apiParam {array} booking
 *
 * @apiExample {curl} Example usage:
{
	"customer_location_id": 1,
	"driver_id": 1,
	"expected_date": "2020-02-02",
	"expected_time": "13:00:00",
	"booking": {
		"1": [
			2, 3
		],
		"2": [
			1
		]
	}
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