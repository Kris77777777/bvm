new Vue({
    el:'#createCustomerLocation',
    data:{
        data:{
            location_code: '',
            client_no: '',
            number_of_location:null,
            client_no_shortcut:null,
            station_id:null,
            province_id:null,
            delivery_location_no:null,
            sub_client:null,
            street_no:null,
            village:null,
            district:null,
            commune:null,
            km:null,
            contact_no:null,
            nature_of_truck_delivery:null,
            address:null,
            logo:null,
            longitude:'',
            latitude:'',
            customer_id:'',
        },
    },

    methods: {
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
             this.data.customer_id=$('#customer_id').val();
            this.data.latitude= $('#latitude').val();
            this.data.client_no=$('#client_no').val();
            axios.post(url+`/customers/location/add`,{
                'location_code':this.data.location_code,
                'customer_id':this.data.customer_id,
                'client_no':this.data.client_no,
                'number_of_location':this.data.number_of_location,
                'client_no_shortcut':this.data.client_no_shortcut,
                'station_id':this.data.station_id,
                'province_id':this.data.province_id,
                'delivery_location_no':this.data.delivery_location_no,
                'sub_client':this.data.sub_client,
                'street_no':this.data.street_no,
                'village':this.data.village,
                'district':this.data.district,
                'commune':this.data.commune,
                'km':this.data.km,
                'contact_no':this.data.contact_no,
                'nature_of_truck_delivery':this.data.nature_of_truck_delivery,
                'address':this.data.address,
                'logo':this.data.logo,
                'longitude':this.data.longitude,
                'latitude':this.data.latitude
            }).then(res => {
                if(res.data.success) {
                    window.location.replace(url + '/customers');
                } else {
                    alert('Can not create customer');
                }
            }).catch(err => {
                alert('Can not create customer');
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
            if(this.data.location_code && this.data.sub_client && this.data.village && this.data.commune && this.data.province_id) {
                this.data.address = this.data.location_code+':,'+ this.data.sub_client +',,'+this.data.village+','+ this.data.commune +','+ this.data.province_id
            }
            },
        getLocationCode(){
            this.data.client_no=$('#client_no').val();
            if(this.data.client_no && this.data.province_id && this.data.station_id && this.data.delivery_location_no){
                this.data.location_code=this.data.client_no+'-'+this.data.province_id+'.'+this.data.station_id+'.'+this.data.delivery_location_no
            }
        }
    },

    watch: {
        'data.sub_client' (){
          this.getAddress();
        },
        'data.village' (){
            this.getAddress();
        },
        'data.commune' (){
            this.getAddress();
        },
        'data.province_id' (){
            this.getAddress();
        },
        'data.province_id' (){
            this.getLocationCode()
        },
        'data.station_id' (){
            this.getLocationCode()
        },
        'data.delivery_location_no' (){
            this.getLocationCode()
        }
    },
});