new Vue({
    el: '#editStation',
    data: {
        data: data,
        station_types: station_types,
        premise_types: premise_types,
        routes: routes,
        customers: customers,
        locations: locations,
        products: products
    },
    methods: {
        save() {
            axios.post(`/station/update`, this.data)
            .then(response => {
                if (response.data.success) {
                    window.location.href = '/station';
                } else {
                    $.confirm({
                        title: 'Message!',
                        content:  'Oop! Something went wrong.',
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
                if(error.response.data.message.location_code) [
                    this.errors.add({
                        field: 'location_code',
                        msg: error.response.data.message.location_code[0]
                    })
                ]                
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
        addStorage() {
            this.data.storages.push({
                'product_id': '',
                'station_id': '',
                'maximum_storage': '',
                'storage_type': 'underground'
            })
        },
        removeStorage(index) {
            this.$delete(this.data.storages, index)
        },
        isExist(index, id){
            for(var j=0; j < this.data.storages.length; j++){
                if(j != index && this.data.storages[j].product_id == id){
                    return false;
                }
            }
            return true;
        },
    }
});
