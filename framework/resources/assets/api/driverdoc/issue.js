/**
 * @api {get} /api/driver/issue/list_available List available issue
 * @apiVersion 1.0.0
 * @apiName ListAvailableIssue
 * @apiGroup Issue
 *
 * @apiHeader {String} Authorize    Authorize token for requesting API.
 * @apiHeader {String} Auth         Authentication token for requesting API.
 *
 * @apiSuccessExample  Response (example):
 HTTP/1.1 200 Success Request
{
    "success": true,
    "data": [
        {
            "icon": "icon",
            "issue": "ឈប់យកប័ណ្ណគយអោយទីស្នាក់ការគយត្រួតពិនិត្យ (ឆ្លងកាត់គយ)"
        },
        {
            "icon": "icon",
            "issue": "ឈប់ពិនិត្យរថយន្ត (ពិនិត្យកង់ ពិនិត្យប៊ូឡុងតាកេ ករណីរថផ្លូវឆ្ងាយ)"
        },
        {
            "icon": "icon",
            "issue": "ឈប់សមត្ថកិច្ច (នគរបាលចរាចរណ៍) ត្រួតពិនិត្យរថយន្ត រឺឯកសាររថយន្ត"
        },
        {
            "icon": "icon",
            "issue": "ឈប់ប៉ះកង់ឡាន"
        },
        {
            "icon": "icon",
            "issue": "រថយន្តមានបញ្ហា (ខូច)"
        },
        {
            "icon": "icon",
            "issue": "ឧប្បត្តិហេតុ រឺគ្រោះថ្នាក់ចរាចរណ៍"
        },
        {
            "icon": "icon",
            "issue": "ឈប់ហូបបាយ"
        },
        {
            "icon": "icon",
            "issue": "ឈប់សំរាក់តាមផ្លូវ (ដេកតាមផ្លូវ)"
        },
        {
            "icon": "icon",
            "issue": "ឈប់បង់បេន"
        },
        {
            "icon": "icon",
            "issue": "ឈប់លាងរថយន្ត"
        },
        {
            "icon": "icon",
            "issue": "ឈប់ឡើងជញ្ជីង"
        },
        {
            "icon": "icon",
            "issue": "ឈប់ស្ទះចរាចរណ៍ ផ្លូវបិទ ផ្លូវខូច (នៅខាងមុខមានឧបសគ្គ)"
        }
    ]
}
 */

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