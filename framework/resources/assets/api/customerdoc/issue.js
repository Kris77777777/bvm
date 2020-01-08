/**
 * @api {get} /api/customer/issue/create Create Issue
 * @apiVersion 1.0.0
 * @apiName Create Issue
 * @apiGroup Issue
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {integer} [booking_id]             Booking ID
 * @apiParam {integer} [is_confirm_off_load]    Confirm Off-load
 * @apiParam {string} [status]                  Status
 * @apiParam {string} note                      Note
 *
 * @apiExample {curl} Example usage:
{
	"booking_id": 1,
	"is_confirm_off_load": 1,
	"status": "Confirm arrival at customer place",
	"note": "Issue"
}
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": ""
}
 */