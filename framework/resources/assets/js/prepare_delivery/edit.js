editPrepareDeliver = new Vue({
    el: '#prepareDelivery',
    data: {
        description: null,
        available_amount: available_amount,
        bookings: bookings,
        prepare_delivery_booking_ids: prepare_delivery_booking_ids,
        compartments: compartments
    },

    mounted() {
    },

    methods: {
        removeBooking(search_id)
        {
            const index = this.prepare_delivery_booking_ids.findIndex(id => id === search_id);

            this.prepare_delivery_booking_ids.splice(index, 1);
        }
    },

    computed: {
        filtered_bookings() {
            return this.bookings.filter(booking => {
                if(this.prepare_delivery_booking_ids.includes(booking.id)) {
                    return true;
                }

                // let can_add = true;
                //
                // booking.compartments.forEach(booking_compartment => {
                //     compartment = this.compartments.find(compartment => {
                //         return compartment.amount == booking_compartment.amount;
                //     });
                //
                //     if(caN)
                // });
                //
                // if(can_add) {
                //
                // }
                //
                // return false;

                return true;
            });
        }
    }
});
