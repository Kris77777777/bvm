new Vue({
    el: '#createCompartment',
    data: {
        customers: '',
        locations: '',
        drivers:'',
        products: products,
        selected_driver_index: null,
        selected_product_index: null,
        selected_compartment_index: null,
        compartments:null,
        driver_id:'',
        customer_id:'',
        customer_location_id:'',
        expected_at:'',
        description:'',
        pickup:'',
        compartment_id:'',
        product_id:'',
        product_and_compartment_ids:[],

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
                        alert('Could not get location data');
                    }
                });
        },

        getTruck: function () {
            axios.get(url + "/booking/truck/list_suggestion?customer_location_id="+this.customer_location_id+"&customer_id="+this.customer_id)
                .then(response=>{
                if(response.data.success){
                    this.drivers = response.data.data;
                }
                else {
                    alert('Could not get driver data');
                }
            })
        },

        submit(){
            this.expected_at= $('#expected_at').val();
            axios.post(url+"/booking/create_booking",{
                'customer_location_id' : this.customer_location_id,
                'customer_id':this.customer_id,
                'driver_id':this.driver_id,
                'expected_at':this.expected_at,
                'product_and_compartment_ids':this.product_and_compartment_ids,
            }).then(res => {
                if(res.data.success) {
                    window.location.replace(url + '/booking');
                } else {
                    alert('Can not create booking');
                }
            }).catch(err => {
                alert('Can not create booking');
            })
        },

        removeCompartment(index) {
            Vue.delete(this.product_and_compartment_ids, index);
        },

        submitCompartment() {
            if(this.selected_compartment_index != null && this.selected_product_index != null) {
                if(this.product_and_compartment_ids.findIndex(item => item.compartment_id === this.compartments[this.selected_compartment_index].id) === -1) {
                    //New Compartment
                    this.product_and_compartment_ids.push({
                        product_id: this.products[this.selected_product_index].id,
                        product_name: this.products[this.selected_product_index].name,
                        compartment_id: this.compartments[this.selected_compartment_index].id,
                        compartment_name: this.compartments[this.selected_compartment_index].name,
                        compartment_amount:this.compartments[this.selected_compartment_index].amount
                    });

                    this.selected_product_index = null;
                    this.selected_compartment_index = null;

                    $('#myModal').modal('hide');
                } else {
                    alert('Compartment already booked.');
                }
            } else {
                alert('Please select product and compartment.');
            }
        }
    },

    watch: {
        selected_driver_index(newValue, oldValue) {
            if(oldValue != null) {
                this.compartments = null;
                this.product_and_compartment_ids = [];
            }

            if(newValue != null) {
                this.driver_id = this.drivers[this.selected_driver_index].driver_id;
                this.compartments = this.drivers[this.selected_driver_index].available_compartments;
            }
        },

        customer_location_id(newValue, oldValue) {
            if(oldValue != null) {
                this.drivers = null;
                this.selected_driver_index = null;
                this.driver_id = null;
            }
        },

        customer_id(newValue, oldValue) {
            if(oldValue != null) {
                this.customer_location_id = null;
            }
        }
    }
});
