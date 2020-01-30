new Vue({
    el: '#createCompartment',
    data: {
        customers: '',
        locations: '',
        drivers:'',
    },
    mounted() {
        axios
            .get(url + '/customers/listAll')
            .then(response => {
                if (response.data.success) {
                    this.customers = response.data.data;
                } else {
                    alert('Could not get data');
                }
            });
    },
    methods: {
        getLocation: function () {
            axios
                .get(url + '/customers/location/list_by_customer?customer_id=' + this.customer_id)
                .then(response => {
                    if (response.data.success) {
                        this.locations = response.data.data;
                    } else {
                        alert('Could not get data');
                    }
                });
        },

        getTruck: function () {
            axios.get(url + "/booking/truck/list_by_customer_id?customer_location_id="+this.customer_location_id+"&customer_id="+this.customer_id)
                .then(response=>{
                if(response.data.success){
                    this.drivers = response.data.data;
                }
                else {
                    alert('Could not get data');
                }
            })
        }
        }
});
