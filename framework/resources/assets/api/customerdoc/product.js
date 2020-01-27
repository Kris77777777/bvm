/**
 * @api {get} /api/customer/product/list List Product
 * @apiVersion 1.0.0
 * @apiName ListProduct
 * @apiGroup Product
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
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
            "id": 1,
            "name": "Risa Quinn",
            "description": "Explicabo Qui asper",
            "image": "http://bvm-project.dev/uploads/f1c68734-b94b-42ba-9df3-7275076fb5ae.jpg"
        }
    ]
}
 */