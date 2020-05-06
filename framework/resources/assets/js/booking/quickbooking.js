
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
        product_compartments: [],
        quick_booking_info:'',
    },
    mounted() {
        this.product_compartments = booking.compartments.map(item => {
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
                    $.confirm({
                        title: 'Message!',
                        content: 'Could not get quick booking data!',
                        type: 'orange',
                        typeAnimated: true,
                        buttons: {
                            close: {
                                text: 'close',
                            },
                        }
                    });
                }
            });

        axios
            .get(url + '/customers/location/list_by_customer?customer_id=' + this.customer_id)
            .then(response => {
                if (response.data.success) {
                    this.locations = response.data.data;
                    this.getTruck();
                } else {
                    $.confirm({
                        title: 'Message!',
                        content: 'Could not get location data!',
                        type: 'orange',
                        typeAnimated: true,
                        buttons: {
                            close: {
                                text: 'Close',
                            },
                        }
                    });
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
                        $.confirm({
                            title: 'Message!',
                            content: 'Could not get driver data!',
                            type: 'orange',
                            typeAnimated: true,
                            buttons: {
                                close: {
                                    text: 'close',
                                },
                            }
                        });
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
                'product_compartments':this.product_compartments,
            }).then(res => {
                if(res.data.success) {
                    window.location.replace(url + '/booking');
                } else {
                    $.confirm({
                        title: 'Message!',
                        content: 'Can not update booking!',
                        type: 'orange',
                        typeAnimated: true,
                        buttons: {
                            close: {
                                text: 'Close',
                            },
                        }
                    });
                }
            }).catch(err => {
                $.confirm({
                    title: 'Message!',
                    content: 'Can not update booking!',
                    type: 'orange',
                    typeAnimated: true,
                    buttons: {
                        close: {
                            text: 'Close',
                        },
                    }
                });
            })
        },

        submitCompartment() {
            if(this.selected_compartment_index != null && this.selected_product_index != null) {
                if(this.product_compartments.findIndex(item => item.compartment_id === this.compartments[this.selected_compartment_index].id) === -1) {
                    //New Compartment
                    this.product_compartments.push({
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
                    $.confirm({
                        title: 'Message!',
                        content: 'Compartment already booked!',
                        type: 'orange',
                        typeAnimated: true,
                        buttons: {
                            close: {
                                text: 'Close'
                            }
                        }
                    });
                }
            } else {
                $.confirm({
                    title: 'Message!',
                    content: 'Please select product and compartment!',
                    type: 'orange',
                    typeAnimated: true,
                    buttons: {
                        close: {
                            text: 'Close',
                        },
                    }
                });
            }
        },

        removeCompartment(index) {
            Vue.delete(this.product_compartments, index);
        },
    },
    watch: {
        selected_driver_index(newValue, oldValue) {
            if(oldValue != null) {
                this.compartments = null;
                this.product_compartments = [];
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