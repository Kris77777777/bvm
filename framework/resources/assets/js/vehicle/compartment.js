new Vue({
    el: '#createCompartment',
    data: {
        data: {
            capacity: '',
            name: '',
            description: '',
            vehicle_id: ''
        }
    },
    mounted() {
        let id = location.pathname.split('/')[2]
        this.data.vehicle_id = !isNaN(id) ? id : ''
    },
    methods: {
        save() {
            axios.post(`/vehicles/${this.data.vehicle_id}/compartment/store`, this.data)
            .then(response => {
                if (response.data.success) {
                    window.location.href = '/vehicles/'+ this.data.vehicle_id + '/edit#compartment';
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
                $.confirm({
                    title: 'Message!',
                    content:  'Cannot create compartment.',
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
            disableBtnSave()
            this.$validator.validateAll().then((result) => {
                let save = true;
                if (result && save) { // result and save are true
                    this.save();
                } else {
                    enableBtnSave();
                    //set Window location to top
                    window.scrollTo(0, 0);
                }
     
            })
        },
    }
})