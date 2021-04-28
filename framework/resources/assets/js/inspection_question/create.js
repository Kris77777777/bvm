
new Vue({
    el:'#createInspectionQuestion',
    data:{
       data:{
            name: '',
            group_id: '',
            sort: 1,
        },
        groups: groups
    },
    methods: {
        save() {
            axios.post(`/inspection-question/store`, this.data)
            .then(response => {
                if (response.data.success) {
                    window.location.href = '/inspection-question';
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
                console.log('error')
            });
        },
     
        submit() {
            this.$validator.validateAll().then((result) => {
                let save = true;
                if (result && save) { // result and save are true
                    this.save();
                } else {
                    //set Window location to top
                    window.scrollTo(0, 0);
                }
     
            })
        },
    },  
})
