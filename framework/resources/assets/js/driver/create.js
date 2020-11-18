createDriver=new Vue({
    el:'#createDriver',
    data:{
       data:{
            first_name:'',
            middle_name:'',
            last_name:'',
            assign_vehicle:'',
            address:'',
            email:'',
            phone_number:'',
            employee_id:'',
            contact_number:'',
            license_number:'',
            issue_date:'',
            expiration_date:'',
            join_date:'',
            leave_date:'',
            password:'',
            gender:'',
            emergency_contact_detail:'',
            driver_image:'',
            documents:[],
            license_image:''
        },
    },
    method:{
        save() {
            axios.post(`/drivers`, this.data
            ).then(response => {
                if (response.data.success) {
                    window.location.href = '/drivers';
                } else {
                    console.log(error);
                     //showAlertError(response.data.message);
                    // hideLoading();
                }
            }).catch(error => {
                // hideLoading();
                // showAlertError('Can not add Driver');
                console.log(error);
            });
        }
    },
        submit() {
            this.$validator.validateAll().then((result) => {
                if(result) {
                    this.save();
                } else {
                    //hideLoading();
                    //set Window location to top
                    window.scrollTo(0, 0);
                }
            })
        },
    })