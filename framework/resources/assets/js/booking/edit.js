
new Vue({
    el:'#editBooking',
    data:{
        locations: locations,
        products: products,
        compartments: compartments,
        expected_at: booking.exected_at,
        description: booking.description,
        product_compartments: product_compartments,
        temp_product_compartment:{
            location_id: booking.customer_location_id
        },
        is_quick_booking: booking.is_quick_booking,
        is_confirm: true
    },
    methods:{
        submit(){
            this.expected_at= $('#expected_at').val();
            if(!this.expected_at) {
                $.confirm({
                    title: 'Message!',
                    content: 'Please fill expected delivery field!',
                    type: 'orange',
                    typeAnimated: true,
                    buttons: {
                        close: {
                            text: 'Close',
                        },
                    }
                });
                return false;
            }
            axios.post(`${url}/booking/${booking.id}/update`,{
                'customer_id':this.customer_id,
                'expected_at':this.expected_at,
                'product_compartments':this.product_compartments,
                'is_confirm': this.is_confirm
            }).then(res => {
                if(res.data.success) {
                    window.location.replace(url + '/booking');
                } else {
                    $.confirm({
                        title: 'Message!',
                        content: 'Can not create booking!',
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
                    content: 'Can not create booking!',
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

        checkVehicleNotInProductCompartment(vehicle_id) {
            console.log(vehicle_id);
            return this.product_compartments.findIndex(product_compartment => {
                return this.compartments.findIndex(compartment => compartment.id === product_compartment.compartment_id && compartment.vehcle_id === vehicle_id) !== -1;
            }) === -1;
        },

        removeCompartment(index) {
            const compartment = this.compartments.find(compartment => compartment.id === this.product_compartments[index].compartment_id);
            Vue.delete(this.product_compartments, index);

            if(!compartment.original_direction && this.checkVehicleNotInProductCompartment(compartment.vehicle_id)) {
                this.compartments.forEach(item => {
                    if(item.vehicle_id === compartment.vehicle_id) {
                        item.direction_id = null;
                    }
                });
            }

            this.resetSelect2Options($('.compartment-select2'));
        },

        addProductCompartment()
        {
            if(!this.temp_product_compartment.location_id || !this.temp_product_compartment.compartment_id || !this.temp_product_compartment.product_id) {
                $.confirm({
                    title: 'Message!',
                    content: 'Please fill all field to add new sale order!',
                    type: 'orange',
                    typeAnimated: true,
                    buttons: {
                        close: {
                            text: 'Close',
                        },
                    }
                });
                return false;
            }

            if(this.product_compartments.findIndex(item => item.compartment_id === this.temp_product_compartment.compartment_id) !== -1) {
                $.confirm({
                    title: 'Message!',
                    content: 'Compartment already added!',
                    type: 'green',
                    typeAnimated: true,
                    buttons: {
                        ok: {
                            text: 'OK',
                            btnClass: 'btn-green',
                        },
                    }
                });
                return false;
            }

            const compartment = this.compartments.find(compartment => compartment.id === this.temp_product_compartment.compartment_id);
            const location = this.locations.find(location => location.id === this.temp_product_compartment.location_id);

            if(!compartment.original_direction_id) {
                this.compartments.forEach(item => {
                    if(item.vehicle_id === compartment.vehicle_id) {
                        item.direction_id = location.direction_id;
                    }
                });
            }

            this.product_compartments.push(Object.assign({}, this.temp_product_compartment));
            this.clearProductCompartment();
        },

        getCompartmentLabel(id)
        {
            const compartment = this.compartments.find(compartment => compartment.id === id);

            if(!compartment) {
                return '';
            }

            return compartment.license_plate + ' - ' + compartment.name + ' - ' +  compartment.amount;
        },

        resetSelect2Options(target)
        {
            var select2Instance = target.data('select2');
            var resetOptions = select2Instance.options.options;
            target.select2('destroy').select2(resetOptions)
        },

        clearProductCompartment()
        {
            this.temp_product_compartment = {
                location_id: booking.customer_location_id
            };

            if(!this.is_quick_booking) {
                $('.location-select2').val(null).trigger('change');
            }

            $('.product-select2').val(null).trigger('change');
            const compartment_select2 = $('.compartment-select2');
            compartment_select2.val(null).trigger('change');
            this.resetSelect2Options(compartment_select2);
        },

        showDirectionLocation(location_id)
        {
            const location = this.locations.find(location => location.id == location_id);
            if(!location) return null;
            return location.direction_name + ' - ' + location.village;
        }
    },

    computed: {
        filtered_compartments()
        {
            return this.compartments.filter(compartment => {
                if(this.product_compartments.findIndex(item => item.compartment_id === compartment.id) !== -1) {
                    return false;
                }

                if(!this.locations || (!compartment.original_direction_id && !compartment.direction_id)) return true;

                const location = this.locations.find(location => location.id === this.temp_product_compartment.location_id);

                if(!location) {
                    return true;
                }
                return compartment.original_direction_id === location.direction_id || compartment.direction_id === location.direction_id;
            });
        }
    }
});