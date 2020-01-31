new Vue({
    el: '#createCompartment',
    data: {
        customers: '',
        locations: '',
        drivers:'',
        products:'',
        selected_driver_index: null,
        compartments:null,
        driver_id:'',
        customer_id:'',
        customer_location_id:'',
        expected_at:'',
        description:'',
        pickup:''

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
        },
        getAvailableCompartment() {
            axios.get(url+"/product/list")
                 .then(response=>{
                if(response.data.success){
                    this.products=response.data.data;
                }
                else{}
            })
        },
        submit(){
            alert('test');
            this.expected_at= $('#expected_at').val();
            axios.post(url+"/booking/create_booking",{

            })
        }
        },

    watch: {
        selected_driver_index() {
            this.driver_id = this.drivers[this.selected_driver_index].driver_id;
            this.compartments = this.drivers[this.selected_driver_index].available_compartments;
        }
    }
});
