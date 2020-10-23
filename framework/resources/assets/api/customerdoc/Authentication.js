/**
 * @api {post} /api/authorize 1. Create Authorize
 * @apiVersion 1.0.0
 * @apiName CreateAuthorize
 * @apiGroup Authentication
 *
 * @apiParam {String} [device_id]      Description
 * @apiParam {String} [device_name]    Description
 * @apiParam {String} [device_info]    Description
 * @apiParam {String} device_os       Description
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": {
        "token": "9dedb436054188f03d12db67d79cd6eb11670982b4ed3b0ed247f47d3f1059f3",
        "device_id": "123",
        "device_name": "nexus 5",
        "device_info": "nexus 5 desc",
        "device_os": "android",
        "expired_date": 1512714128
    }
}
 */

/**
 * @api {post} /api/customer/auth/login 2. Login
 * @apiVersion 1.0.0
 * @apiName Login
 * @apiGroup Authentication
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {string} [language]   Language | default 'en'
 *
 * @apiParam {String} phone_number          Phone Number
 * @apiParam {String} password              Password
 *
 * @apiExample {curl} Example usage:
{
    "phone_number" : "012374859",
    "password" : "password"
}
 *
 * @apiErrorExample  Response (example):
 HTTP/1.1 400 Bad Request
{
    "success": false,
    "message": "Invalid Phone Number or Password."
}
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": {
        "access_token": "503d0767ac50500bca1e0b840afe03eea9726230142a70a9179a3e11d71a9a9b",
        "expired_date": 1592621234,
        "customer": {
            "id": 3,
            "name": "Urielle Compton",
            "email": "segorow@mailinator.com",
            "address": "Facere non dolorem t",
            "phone_number": "753",
            "gender": "Male"
        }
    }
}
 */