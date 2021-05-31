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
 * @api {post} /api/driver/auth/login 2. Login
 * @apiVersion 1.0.0
 * @apiName Login
 * @apiGroup Authentication
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {string} [Locale]   Language are `en`, `km` | default 'en'
 *
 * @apiParam {String} phone_number          Phone Number
 * @apiParam {String} password              Password
 *
 * @apiExample {curl} Example usage:
{
    "phone_number" : "0962201242",
    "password" : "12345678"
}
 *
 * @apiErrorExample  Response (example):
 HTTP/1.1 400 Bad Request
{
    "success": false,
    "message": "លេខទូរស័ព្ទ ឬ ពាក្យសម្ងាត់មិនត្រឹមត្រូវទេ។"
}
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": {
        "access_token": "2b2a092c22e1d0d39bc3e7c9dd8313e1b103e7cfd14c613712368b896e744999",
        "expired_date": 1637375620,
        "driver": {
            "id": 1,
            "name": "sross viechq",
            "phone_number": "0962201242",
            "gender": "male",
            "image": "http://bvm-dev.me/uploads/91834eef-935c-46ba-8c57-16cef69a33ac.png"
        }
    }
}
 */


 /**
 * @api {post} /api/driver/auth/logout 3. Logout
 * @apiVersion 1.0.0
 * @apiName Logout
 * @apiGroup Authentication
 *
 * @apiHeader {string} Authorize    Authorize token for requesting API.
 * @apiHeader {string} Auth         Authentication token for requesting API.
 *
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": "Logout Success!"
}
 */