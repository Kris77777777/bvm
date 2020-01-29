// createDriver = new Vue({
//     el: '#createCompartment',
//     data: {
//         data: {
//             customer_id: '',
//             location: '',
//             expected_delivery: '',
//             truck: '',
//             description: '',
//         },
//     },
    new Vue({
            el: '#createCompartment',
            data: {
                customers:'',
                locations:'',
            },
        mounted () {
            axios
                .get(url + '/customers/listAll')
                .then(response => {
                    if(response.data.success) {
                        this.customers = response.data.data;
                    }else {

                    }
                });
        },
        methods: {
            getLocation:function () {
                axios
                    .get(url + '/customers/location/list_by_customer?customer_id=' + this.customer_id)
                    .then(response => {
                        if(response.data.success) {
                            this.locations = response.data.data;
                        }else {

                        }
                    });
            }
        }
        });
