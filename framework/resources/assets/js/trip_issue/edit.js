import SingleImageUploader from '../components/SingleImageUploader'

new Vue({
    el: '#editTripIssue',
    components: {
        SingleImageUploader
    },
    data: {
        data: data,
        error: '',
        image: data.icon || '',
    },

    methods: {
        save() {
            axios.post(`/trip_issue/update`, this.data)
            .then(response => {
                if (response.data.success) {
                    window.location.href = '/trip_issue';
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
                    content:  'Cannot update Trip Issue.',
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
