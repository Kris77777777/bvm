
new Vue({
    el:'#quickBooking',
    data:{
        booking_id: booking.id,
        customers: '',
        locations: '',
        drivers:'',
        products: products,
        selected_driver_index: null,
        selected_product_index: null,
        selected_compartment_index: null,
        compartments: null,
        driver_id: booking.driver_id,
        customer_id: booking.customer_id,
        customer_location_id: booking.customer_location_id,
        expected_at: booking.exected_at,
        description: booking.description,
        pickup: '',
        compartment_id: '',
        product_id: '',
        product_and_compartment_ids: [],
        quick_booking_info:'',
        check_status:booking.check_status,
    },
    mounted() {
        this.product_and_compartment_ids = booking.compartments.map(item => {
            return {
                'compartment_amount' : item.amount,
                'compartment_name' : item.name,
                'compartment_id' : item.id,
                'product_id' : item.pivot.product_id,
                'product_name' : this.products.find(product => product.id == item.pivot.product_id).name
            }
        });
        axios
            .get(url+'/booking/list_quick_booking_info?booking_id='+this.booking_id)
            .then(response=>{
                if(response.data.success){
                    this.quick_booking_info=response.data.data;
                }else {
                    alert('Could not get quick booking data')
                }
            });

        axios
            .get(url + '/customers/location/list_by_customer?customer_id=' + this.customer_id)
            .then(response => {
                if (response.data.success) {
                    this.locations = response.data.data;
                    this.getTruck();
                } else {
                    alert('Could not location get data');
                }
            });
    },
    methods:{
        getTruck() {
            axios.get(url + "/booking/truck/list_suggestion_by_booking?booking_id="+this.booking_id+"&customer_location_id="+this.customer_location_id+"&customer_id="+this.customer_id)
                .then(response=>{
                    if(response.data.success){
                        this.drivers = response.data.data;
                        if(this.driver_id) {
                            this.selected_driver_index = this.drivers.findIndex(driver => driver.driver_id == this.driver_id);
                        }
                    }
                    else {
                        alert('Could not get driver data');
                    }
                })
        },

        submit() {
            this.expected_at = $('#expected_at').val();

            axios.post(`${url}/booking/${this.booking_id}/update`,{
                'customer_location_id' : this.customer_location_id,
                'customer_id':this.customer_id,
                'driver_id':this.driver_id,
                'expected_at':this.expected_at,
                'product_and_compartment_ids':this.product_and_compartment_ids,
                'check_status':this.check_status,
            }).then(res => {
                if(res.data.success) {
                    window.location.replace(url + '/booking');
                } else {
                    alert('Cannot update booking');
                }
            }).catch(err => {
                alert('Cannot update booking');
            })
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
        },

        removeCompartment(index) {
            Vue.delete(this.product_and_compartment_ids, index);
        },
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
        }
    }
});