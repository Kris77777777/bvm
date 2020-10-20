/**
 * @api {get} /api/driver/trip_issue/list_available List available issue
 * @apiVersion 1.0.0
 * @apiName ListAvailableIssue
 * @apiGroup Issue
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 * @apiHeader {String} Locale       Language for requesting API.
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": [
           {
                   "id": 1,
                   "name": "តេស្ត",
                   "icon": "http://bvm.test/uploads/50cba3ec-c277-45e0-86af-c6a758bb2ce4.jpg"
               },
               {
                   "id": 2,
                   "name": "",
                   "icon": "http://bvm.test/uploads/862825c1-1c6e-43cc-ad83-b6945dbbfb77.jpg"
               },
               {
                   "id": 3,
                   "name": "",
                   "icon": "http://bvm.test/uploads/d3c6bccb-dd16-494e-90ae-9f793e48acc2.jpg"
               },
               {
                   "id": 4,
                   "name": "",
                   "icon": "http://bvm.test/uploads/50a1f1ae-ee11-4c2e-b3be-b7d214daa20b.jpg"
               },
               {
                   "id": 5,
                   "name": "",
                   "icon": "http://bvm.test/uploads"
               }
    ]
}
 */

/**
 * @api {post} /api/driver/trip_issue/create Create Issue
 * @apiVersion 1.0.0
 * @apiName Create Issue
 * @apiGroup Issue
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiParam {integer} [delivery_id]             Delivery ID
 * @apiParam {string} issue
 *
 * @apiExample {curl} Example usage:
{
    	"issues" : [{
          "delivery_id" : 1,
          "trip_issue_id" : 2
        },
        {
          "delivery_id" : 1,
          "trip_issue_id" : 3
        }
        ]
}
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": ""
}
 */