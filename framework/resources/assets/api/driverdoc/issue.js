/**
 * @api {post} /api/driver/issue/create Create Issue
 * @apiVersion 1.0.0
 * @apiName Create Issue
 * @apiGroup Issue
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {integer} [booking_id]             Booking ID
 * @apiParam {string} issue
 *
 * @apiExample {curl} Example usage:
{
	"prepare_delivery_id": 1,
	"issue": "testing create issue"
}
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": ""
}
 */