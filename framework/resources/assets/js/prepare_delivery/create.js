createPrepareDeliver = new Vue({
    el: '#CreatePrepareDelivery',
    data: {
        data: {
            vehicle_id: null,
            direction_id: null
        },
        booking_compartments: booking_compartments,
        vehicles: vehicles,
        selected_booking_compartments: []
    },

    methods: {
        selectCompartment(index)
        {
            const booking_compartment = this.filtered_booking_compartments[index];

            if(!this.selected_track_info) {
                Vue.set(this.data, 'vehicle_id', booking_compartment.vehicle_id);
                $('.truck-select2').val(booking_compartment.vehicle_id).trigger('change');
            }

            if(booking_compartment.direction_id != this.data.direction_id) {
                Vue.set(this.data, 'direction_id', booking_compartment.direction_id);
                $('.direction-select2').val(booking_compartment.direction_id).trigger('change');
            }

            const compartment = this.selected_track_info.compartments.find(compartment => !compartment.is_selected && compartment.amount == booking_compartment.compartment_amount);
            compartment.is_selected = true;

            this.selected_booking_compartments.push(booking_compartment);
        },

        removeSelectCompartment(index)
        {
            const selected_booking_compartment = this.selected_booking_compartments[index];

            const compartment = this.selected_track_info.compartments.find(compartment => compartment.amount == selected_booking_compartment.compartment_amount && compartment.is_selected);
            compartment.is_selected = false;

            this.selected_booking_compartments.splice(index, 1);
        },

        submit()
        {
            const delivery_date =  $('#deliveryDate').val();
            const expected_date =  $('#expectedDate').val();

            // if(!delivery_date || !expected_date || !this.selected_booking_compartments.length) {
                // alert('Please fill all field and Sale Order to prepare delivery');
             //   return false;
            // }
            this.$validator.validateAll().then((result) => {
                if(result) {
                    axios.post(url+"/prepare_delivery/store",{
                        'vehicle_id':this.data.vehicle_id,
                        'delivery_date':delivery_date,
                        'expected_date':expected_date,
                        'description': this.data.description,
                        'selected_booking_compartments': this.selected_booking_compartments.map(booking_compartment => { return {'booking_id': booking_compartment.booking_id, 'compartment_id' : booking_compartment.compartment_id}}),
                    }).then(res => {
                        if(res.data.success) {
                            window.location.replace(url + '/prepare_delivery');
                        } else {
                            $.confirm({
                                title: 'Message!',
                                content: 'Can not prepare delivery!',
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
                            content: 'Can not prepare delivery!',
                            type: 'orange',
                            typeAnimated: true,
                            buttons: {
                                close: {
                                    text: 'Close',
                                },
                            }
                        });
                    })
                } else {
                    window.scrollTo(0, 0);
                }
            })
        }
    },

    computed:
    {
        filtered_booking_compartments() {
            return this.booking_compartments.filter(booking_compartment => {
                if(this.data.direction_id != null && booking_compartment.direction_id != this.data.direction_id) return false;

                if(this.selected_booking_compartments.find(selected_booking_compartment => selected_booking_compartment.booking_id == booking_compartment.booking_id && selected_booking_compartment.compartment_id == booking_compartment.compartment_id)) return false;

                if(this.data.vehicle_id != null) {
                    let can_select = false;
                    this.selected_track_info.compartments.forEach(compartment => {
                        if(!compartment.is_selected && compartment.amount == booking_compartment.compartment_amount) {
                            can_select = true;
                        }
                    });

                    return can_select;
                }

                return true;
            });
        },

        selected_track_info()
        {
            return this.vehicles.find(vehicle => vehicle.id  == this.data.vehicle_id);
        }
    },

    watch: {
        'data.vehicle_id'(newValue, oldValue) {
            if(oldValue != null) {
                const vehicle = this.vehicles.find(vehicle => vehicle.id  == oldValue);

                vehicle.compartments.forEach(compartment => {
                    compartment.is_selected = false;
                });
            }
        },

        selected_booking_compartments()
        {
            $('.truck-select2').prop('disabled', this.selected_booking_compartments.length);
            $('.direction-select2').prop('disabled', this.selected_booking_compartments.length);
        }
    }
});