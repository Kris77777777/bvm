/**
 * @api {post} /api/customer/order/complete/:order_id 1. Order Completed
 * @apiVersion 1.0.0
 * @apiName Order Completed
 * @apiGroup Order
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