new Vue({
    el : '#createCustomerLocation',
    data: {
        data: {
            sub_client :  '',
            location_code :  '',
            client_no :  '',
            number_of_location : null,
            client_no_shortcut : null,
            station_id : null,
            station_code : '',
            province_id  :  null,
            province_code : '',
            delivery_location_no : null,
            sub_customer_id : null,
            street_no : null,
            village_id : null,
            district_id : null,
            commune_id : null,
            km : null,
            contact_no : null,
            nature_of_truck_delivery : null,
            address : null,
            logo : '',
            longitude : '',
            latitude : '',
            customer_id : '',
            station_no : '',
            direction_id : '',
            mission_allowance : '',
            
        },  
        directions : directions,
        stations : stations,
        provinces: provinces,
        districts : [],
        communes : [],
        villages : [],
        sub_customers : sub_customers,
        sub_customer_no : ''
    },
    // mounted() {
    //     axios
    //         .get(url+'/customers/location/list_station')
    //         .then(response=>{
    //             if(response.data.success){
    //                 this.data.stations=response.data.data;
    //             }else {
    //                 $.confirm({
    //                     title: 'Message!',
    //                     content: 'Can not get station!',
    //                     type: 'orange',
    //                     typeAnimated: true,
    //                     buttons: {
    //                         close: {
    //                             text: 'Close',
    //                         },
    //                     }
    //                 });
    //             }
    //         });
    // },
    methods: {
        getStation() {
            let sta = this.stations.find(x=>x.id == this.data.station_id);
            this.data.station_code=sta.code
            this.data.station_no=sta.name
        },
        getSubCustomer() {
            let sta = this.sub_customers.find(x=>x.id == this.data.sub_customer_id);
            this.data.sub_client= sta.name
            this.sub_customer_no=sta.customer_no
            // this.data.station_no=sta.name
        },

        getDistrict(){
            let result_districts = districts.filter(x=>x.province_id == this.data.province_id);
            this.districts = result_districts;
            this.data.district_id = '';
            this.data.commune_id = '';
            this.data.village_id = '';
            $('.district_select2').trigger('change').val(null);
            $('.commune_select2').trigger('change').val(null);
            $('.village_select2').trigger('change').val(null);
            this.getCommune();

            let pro = this.provinces.find(x=>x.id == this.data.province_id);
            this.data.province_code=pro.code
        },

        getCommune(){
            let result_communes = communes.filter(x=>x.district_id == this.data.district_id);
            this.communes = result_communes;
            this.data.commune_id = '';
            this.data.village_id = '';
            $('.commune_select2').trigger('change').val(null);
            $('.village_select2').trigger('change').val(null);
            this.getVillage();
        },

        getVillage(){
            let result_villages = villages.filter(x=>x.commune_id == this.data.commune_id);
            this.villages = result_villages
        },

        uploadImageLogo(event) {
            let image = event.target.files[0];
            let reader = new FileReader();
            reader.readAsDataURL(image);
            reader.onload = event =>{
                this.data.logo = event.target.result
            }
        },
        save() {
             this.data.longitude= $('#longitude').val();
            this.data.latitude= $('#latitude').val();
            this.data.client_no=$('#client_no').val();
            this.data.customer_id =$('#customer_id').val();
            axios.post(url+`/customers/location/add`, this.data).then(res => {
                if(res.data.success) {
                    window.location.replace(url + '/customers/'+ this.data.customer_id+'/edit#locations-tab');
                } else {
                    $.confirm({
                        title: 'Message!',
                        content: 'Can not create customer!',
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
                    content: 'Can not create customer!',
                    type: 'orange',
                    typeAnimated: true,
                    buttons: {
                        close: {
                            text: 'Close',
                        },
                    }
                });
            });
        },

        submit() {
            this.$validator.validateAll().then((result) => {
                if(result) {
                    this.save();
                } else {
                    window.scrollTo(0, 0);
                }
            })
        },
        getAddress(){
            if(this.data.location_code && this.data.sub_client && this.data.station_no && this.data.street_no && this.data.village && this.data.commune && this.data.province_code) {
                this.data.address = this.data.location_code+':,'+ this.data.sub_client +','+this.data.station_no+','+this.data.street_no+','+this.data.village+','+ this.data.commune +','+ this.data.province_code
            }
            },
        getLocationCode(){
            if(this.data.client_no_shortcut && this.data.province_code && this.data.station_code && this.data.delivery_location_no){
                this.data.location_code=this.data.client_no_shortcut+'-'+this.data.province_code+'.'+this.data.station_code+'.'+this.data.delivery_location_no
            }
        }
    },

    watch: {
        'data.sub_client' (){
          this.getAddress();
        },
        'data.station_no'(){
            this.getAddress()
        },
        'data.street_no'(){
            this.getAddress()
        },
        'data.village' (){
            this.getAddress();
        },
        'data.commune' (){
            this.getAddress();
        },
        'data.province_code' (){
            this.getAddress();
        },
        'data.client_no_shortcut'(){
            this.getLocationCode()
        },
        'data.province_code' (){
            this.getLocationCode()
        },
        'data.station_code' (){
            this.getLocationCode()
        },
        'data.delivery_location_no' (){
            this.getLocationCode()
        }
    },
});