
new Vue({
    el: '#editDirection',
    data: {
        data: data,
        main_roads: main_roads
    },
    methods: {
        save() {
            axios.post(`/direction/update`, this.data)
            .then(response => {
                if (response.data.success) {
                    window.location.href = '/direction';
                } else {
                    $.confirm({
                        title: 'Message!',
                        content: 'Oop! Something went wrong.',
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
                showAlertError('Can not update direction');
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
