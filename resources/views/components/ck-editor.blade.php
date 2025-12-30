<div wire:ignore>
    <style>
        .ck-editor__editable:not(.ck-editor__nested-editable) {
            min-height: 200px;
        }

        .sp-replacer {
            width: 100%;
            height: 38.4px;
        }

        .sp-dd {
            display: none
        }

        .inputColorWrapper {
            position: relative;
        }

        .inputColorVal {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #fff;
        }

        .input-group i {
            color: inherit;
        }

        .kt-checkbox>span {
            top: -3px;
        }
    </style>
    <div wire:ignore class="form-group">
        <label for="{{$attributes['id']}}"> {{ $attributes['label'] }}
            @isset($attributes['required'])
            @if ($attributes['required'] == 1)
            <span class="required_star">*</span>
            @endif
            @else
            <span class="required_star">*</span>
            @endisset
        </label>
        <div id="{{$attributes['id']}}" class="editor">
            {!! $attributes['data'] !!}
        </div>
        <span class="form-text text-muted"></span>
        @error($attributes['id'])
        <span class="text-danger">
            {{ $message }}
        </span>
        @enderror
    </div>
</div>

@push('js')
<script>
    let editorObject{{$attributes['id']}};
            let i{{$attributes['id']}} = 0;
            var getEditor{{$attributes['id']}} = function(){
                if (window.editors) {
                    console.log(window.editors);
                    editorObject{{$attributes['id']}} = window.editors.{{$attributes['id']}}
                    if (editorObject{{$attributes['id']}}) {
                        initCk();
                        editorObject{{$attributes['id']}}.model.document.on('change:data', () => {
                            @this.set('{{ $attributes['id'] }}', editorObject{{$attributes['id']}}.getData());
                        })
                    }
                }
            };
          
            initCk();
           function initCk(){
            if (editorObject{{$attributes['id']}})  {
                editorObject{{$attributes['id']}}.destroy();
              }
    
            ClassicEditor
                .create(document.querySelector('#{{ $attributes['id'] }}'), {
                    image: {
                    resizeUnit: "%",
                    },
                    extraPlugins: [SimpleUploadAdapterPlugin],
                    language: 'ar'
                })
                .then(editor => {
    
                    editorObject{{$attributes['id']}} = editor;
    
                    editor.model.document.on('change:data', () => {
                        @this.set('{{ $attributes['id'] }}', editor.getData());
                    })
                })
                .catch(error => {
                    console.error(error);
                });
           }
</script>
@endpush