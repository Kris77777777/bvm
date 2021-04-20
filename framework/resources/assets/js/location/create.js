
new Vue({
    el: '#createLocation',
    data: {
        data: {
            province_id: '',
            district_id: '',
            commune_id: '',
            province_code: '',
            district_code: '',
            commune_code: '',
            division_code: '',
            note: ''
        },
        provinces: provinces,
        districts: districts,
        communes: communes,
    },
    methods: {
        save() {
            if(!this.data.province_code) {
                return this.errors.add({
                    field: 'province_code',
                    msg: 'The Provsince Code filed is required'
                })
            }
            if(!this.data.district_code) {
                return this.errors.add({
                    field: 'district_code',
                    msg: 'The District Code filed is required'
                })
            }
            if(!this.data.commune_code) {
                return this.errors.add({
                    field: 'commune_code',
                    msg: 'The Commune Code filed is required'
                })
            }
            if(!this.data.division_code) {
                return this.errors.add({
                    field: 'division_code',
                    msg: 'The Division Code filed is required'
                })
            }

            axios.post(`/location/store`, this.data)
            .then(response => {
                if (response.data.success) {
                    window.location.href = '/location';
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
                showAlertError('Can not add location');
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
        getDistrict(){
            let result_districts = districts.filter(x=>x.province_id == this.data.province_id);
            this.districts = result_districts;
            this.data.district_id = '';
            this.data.commune_id = '';
            $('#district').trigger('change').val(null);
            $('#commune').trigger('change').val(null);
            this.getCommune();
    
            let pro = this.provinces.find(x=>x.id == this.data.province_id);
            this.data.province_code = pro.code
        },
    
        getCommune(){
            let result_communes = communes.filter(x=>x.district_id == this.data.district_id);
            this.communes = result_communes;
            this.data.commune_id = '';
            $('#commune').trigger('change').val(null);

            if(this.data.district_id) {
                let district = this.districts.find(x=>x.id == this.data.district_id);
                this.data.district_code = district.code
            }
            
        },

        getCommuneCode(){
            let commune = this.communes.find(x=>x.id == this.data.commune_id);
            this.data.commune_code = commune.code
            this.data.division_code = commune.code
        },
    }
});
