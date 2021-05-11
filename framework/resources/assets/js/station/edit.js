new Vue({
    el: '#editStation',
    data: {
        data: data,
        station_types: station_types,
        premise_types: premise_types,
        routes: routes,
        customers: customers,
        products: products,
        provinces: provinces,
        districts: districts,
        communes: communes,
        villages: villages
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
        getDistrict(){
            let result_districts = districts.filter(x=>x.province_id == this.data.province_id);
            this.districts = result_districts;
            this.data.district_id = '';
            this.data.commune_id = '';
            $('#district').trigger('change').val(null);
            $('#commune').trigger('change').val(null);
            this.getCommune();
    
            let province = this.provinces.find(x=>x.id == this.data.province_id);
            this.data.province_code = province ? province.code : ''
        },
    
        getCommune(){
            let result_communes = communes.filter(x=>x.district_id == this.data.district_id);
            this.communes = result_communes;
            this.data.commune_id = '';
            $('#commune').trigger('change').val(null);

            if(this.data.district_id) {
                let district = this.districts.find(x=>x.id == this.data.district_id);
                this.data.district_code = district ? district.code : ''
            }
            
        },

        getVillageCode(){
            let village = this.villages.find(x=>x.id == this.data.village_id);
            this.data.village_code = village ? village.code : ''
        },

        getVillage(){
            let result_villages = villages.filter(x=>x.commune_id == this.data.commune_id);
            this.villages = result_villages;
            this.data.village_id = '';
            $('#village').trigger('change').val(null);

            if(this.data.commune_id) {
                let commune = this.communes.find(x=>x.id == this.data.commune_id);
                this.data.commune_code = commune ? commune.code : ''
            }
            
        },
    }
});
