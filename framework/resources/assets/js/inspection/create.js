import DatePicker from 'vue2-datepicker';
import 'vue2-datepicker/index.css';

new Vue({
    el:'#createInspection',
    components: {
        DatePicker,
    },
    data:{
       data:{
            vehicle_id: '',
            type: '',
            inspection_type : '',
            questionaire_group : '',
            inspection_question : '',
            mileage : '',
            inspection_date : '',
            note: '',
            question_groups: []
        },
        groups: groups,
        vehicles: vehicles,
    },
    mounted() {
        this.data.question_groups = groups
    },
    methods: {
        save() {
            axios.post(`/vehicle-inspection`, this.data)
            .then(response => {
                if (response.data.success) {
                    window.location.href = '/vehicle-inspection';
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
        checkAll(index) {
            this.data.question_groups[index].questions.forEach(question => {
                return question.answer = this.data.question_groups[index].is_all
            })
        }
    },  
})