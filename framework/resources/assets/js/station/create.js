new Vue({
    el: '#createStation',
    data: {
        data: {
            name: '',
            location_code: '',
            maximum_do_storage: '',
            do_storage_type: 'underground',
            maximum_ea92_storage: '',
            ea92_storage_type: 'underground',
            maximum_ea95_storage: '',
            ea95_storage_type: 'underground',
            location_id: '',
            distance: '',
            customer_id: '',
            station_contact_number: '',
            station_type_id: '',
            premise_type_id: '',
            route_id: '',
            mission_allowance: '',
        },
        station_types: station_types,
        premise_types: premise_types,
        routes: routes,
        customers: customers,
        locations: locations
    },
    methods: {
        save() {
            axios.post(`/station/store`, this.data)
            .then(response => {
                if (response.data.success) {
                    window.location.href = '/station';
                } else {
                    $.confirm({
                        title: 'Message!',
                        content:  response.data.message,
                        type: 'orange',
                        typeAnimated: true,
                        buttons: {
                            close: {
                                text: 'Close',
                            },
                        }
                    });
                }
            }).catch(error => {
                showAlertError('Can not add station');
            });
        },
        submit() {            
            this.$validator.validateAll().then((result) => {
                if (result) {
                    this.save();
                } else {
                    //set Window location to top
                    window.scrollTo(0, 0);
                }
            })
        },
    }
});
