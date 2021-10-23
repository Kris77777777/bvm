<template>
    <div class="row">
        <div class="col-sm-4 col-md-2 text-center" v-for="(doc, index) in documents" :key="index">
            <img v-if="!doc.content"
                :src="defaultImage" 
                alt="" 
                class="img-fluid"
                @click="chooseFile(index)"
                style="width: 100%; display: block; cursor: pointer;"/>
            
            <iframe v-else
                :src="doc.content" 
                type="application/pdf" 
                style="width: 90%"
                frameborder="0">
            </iframe>

            <input
                type="file"
                accept=".pdf"
                v-validate="'ext:pdf'"
                :name="'document' + index"
                data-vv-as="Document"
                ref="choosefile"
                @change="uploadFiles($event, index)"
                style="display: none;"
                :data-size="size"/>

                <span class="text-danger"> {{errors.first('document' + index)}} </span>

            <button type="button" 
                class="btn btn-link text-danger"
                @click="removeFile(index)">
                Remove
            </button>
            <button type="button"
                @click="viewFile(index)"
                class="btn btn-link">
                View
            </button>
        </div>
        <div class="col-sm-4 col-md-2 col-x-12">
            <button class="btn btn-primary"
                @click="addFile()"
                type="button">
                <i class="fa fa-plus"></i>
                Add Document
            </button>
            <p class="small text-info">** File is only .pdf</p>
        </div>
        
        <div class="modal fade" id="pdf_view_modal" tabindex="-1" role="dialog" aria-labelledby="pdf_view" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">View</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <iframe id="view_document_body"
                        src=""
                        type="application/pdf" 
                        frameborder="0"
                        style="width: 100%; min-height: 400px">
                    </iframe>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
                </div>
            </div>
        </div>  
    </div>
</template>

<script>
export default {
    name: 'MultiFileUploader',
    data: function() {
        return {
            documents: [{
                content: '',
                media_id: ''
            }]
        }
    },
    mounted() {
        if(this.value.length > 0) {
            this.documents = this.value.map((val, index) => {
                return {
                    content: window.location.origin + '/' + val.file_url || '',
                    media_id : val.id || ''
                }
            })
        }
    },
    props: {
        docs: {},
        size: {},
        defaultImage: {},
        value: {}
    },
    methods: {
        chooseFile(index) {
                this.$refs.choosefile.value = null;
                this.$refs.choosefile[index].click();
            },
        uploadFiles(event, index) {
            const defaultSize = $(event.target).data('size');
            const input = event.target;
            if (input.files && input.files[0]) {
                const size = input.files[0].size / 2048 / 2048
                if (size < defaultSize) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        const type = e.target.result.split(';')[0].split('/')[1];
                        if(type != 'pdf') {
                            $.confirm({
                                title: 'Message!',
                                content:  'Document must be pdf file.',
                                type: 'orange',
                                typeAnimated: true,
                                buttons: {
                                    close: {
                                        text: 'Close',
                                    },
                                }
                            });

                            e.target.result = null
                        }
                        this.documents[index].content = e.target.result

                        this.$emit('input', this.documents)
                    };
                    reader.readAsDataURL(input.files[0])
                } else {
                    $.dialog({
                        title: this.label + ' Size',
                        content: `${ this.label } size must be less than  ${ defaultSize }  MB`
                    });
                }
            }
        },
        removeFile(index){
            if (index !== undefined){
                this.$delete(this.documents, index)
                this.$emit('input', this.documents)
            }
        },
        addFile() {
            this.documents.push({
                content: '',
                media_id: ''
            })
        },
        viewFile(index) {
            $('#pdf_view_modal').modal('show')
            $('#view_document_body').attr("src", this.documents[index].content || this.defaultImage)
        }
    }
}

</script>