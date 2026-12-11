@extends('admin.master')
@section('css_content')
    <style>
        .maantable img{
            width: 100px;
        }
        .size-alert{
            font-size: 10px;
            margin-left: 10px;
        }
    </style>
@endsection
@section('main_content')

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
    @include('admin.layouts._message')
    <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <!-- Content Header  Title -->
                        <h1>{{ __('News Category') }}</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">{{ __('News Manage') }}</a></li>
                            <li class="breadcrumb-item active">{{ __('News Category') }}</li>
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">

                        <div class="card">
                            <div class="card-header col-12 d-flex flex-wrap align-items-center justify-content-between">
                                <div>
                                    <h3 class="card-title mb-0">{{ __('Category List & Sequence Arrangement') }}</h3>
                                </div>
                                <div class="d-flex align-items-center" style="gap:0.5rem;">
                                    @if(Auth::user()->hasPermission('edit'))
                                        <button type="submit" form="cat-order-form" class="btn btn-sm btn-warning font-weight-bold">
                                            <i class="fas fa-sort-numeric-down mr-1"></i> {{ __('Save Sequence Order') }}
                                        </button>
                                    @endif
                                    @if(Auth::user()->hasPermission('create'))
                                        <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#modal-default">
                                            <span class="fas fa-plus"></span> {{ __('Add Category') }}
                                        </button>
                                    @endif
                                </div>
                            </div>
                            <form id="cat-order-form" action="{{ route('admin.news.category.reorder') }}" method="POST" style="display:none;">
                                @csrf
                            </form>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered maantable">
                                        <thead>
                                        <tr>
                                            <th>{{ __('#') }}</th>
                                            <th style="min-width:140px;">{{ __('Arrange / Sequence') }}</th>
                                            <th>{{ __('Name') }}</th>
                                            <th>{{ __('Dzongkha Name') }}</th>
                                            <th>{{ __('Slug') }}</th>
                                            <th>{{ __('Image') }}</th>
                                            <th>{{ __('Menu Publish') }}</th>
                                            <th class="maanaction">{{ __('Action') }}</th>
                                        </tr>
                                        </thead>
                                        <tbody id="cat-sortable-body">

                                        @foreach($categories as $key=>$category)
                                            <tr class="cat-order-row" data-cat-id="{{ $category->id }}">
                                                <td class="cat-row-idx">{{ $loop->iteration }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center" style="gap:0.25rem;">
                                                        <input type="number"
                                                               form="cat-order-form"
                                                               name="orders[{{ $category->id }}]"
                                                               value="{{ $category->sort_order ?? $loop->iteration }}"
                                                               min="0"
                                                               class="form-control form-control-sm text-center cat-order-input"
                                                               style="width:62px;"
                                                               aria-label="Sequence order for {{ $category->name }}">
                                                        <button type="button" class="btn btn-xs btn-outline-secondary cat-move-up" title="Move Up"><i class="fas fa-arrow-up"></i></button>
                                                        <button type="button" class="btn btn-xs btn-outline-secondary cat-move-down" title="Move Down"><i class="fas fa-arrow-down"></i></button>
                                                    </div>
                                                </td>
                                                <td><strong>{{ $category->name }}</strong></td>
                                                <td style="font-family:'Jomolhari',serif;">{{ $category->dzongkha_name ?: '—' }}</td>
                                                <td><code>{{ $category->slug }}</code></td>
                                                <td><img src="{{ asset($category->image) }}"></td>
                                                <td>
                                                    <div class=" custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                                        <input type="checkbox" class="custom-control-input status-item" name="menu_publish_{{$category->id}}" id="menu_publish_{{$category->id}}" data-id ="{{$category->id}}" data-status-text="News Category" @if($category->menu_publish) checked @endif>
                                                        <label class="custom-control-label" for="menu_publish_{{$category->id}}"></label>
                                                    </div>
                                                </td>
                                                <td class="maanaction">
                                                    <div class="row" id="maanaction-in">

                                                        {{--edit opiton--}}
                                                        @if(Auth::user()->hasPermission('edit'))
                                                            <a href=""  class="edit-item" id="edit-item_{{$category->id}}" data-toggle="modal" data-target="#modal-edit" data-id ="{{$category->id}}"  data-name ="{{$category->name}}" data-dzname ="{{$category->dzongkha_name}}" data-slug ="{{$category->slug}}" data-type ="{{$category->type}}" data-order ="{{$category->sort_order ?? 0}}" >
                                                                <i class="fa fa-edit text-info"></i>
                                                            </a>

                                                        @endif
                                                        {{-- delete option--}}
                                                        @if(Auth::user()->hasPermission('delete'))

                                                            <form class="archiveItem" action="{{ route('admin.news.category.destroy',$category->id) }}" method="post" >
                                                                @csrf
                                                                @method('delete')
                                                                <a onclick="onSubmitDelete(this)"
                                                                   id="{{$category->id}}">
                                                                    <i class="fa fa-trash text-danger"></i>
                                                                </a>

                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach

                                        </tbody>
                                    </table>
                                </div>

                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer d-flex flex-wrap justify-content-between align-items-center">
                                <div>{{ $categories->links() }}</div>
                                @if(Auth::user()->hasPermission('edit'))
                                    <button type="submit" form="cat-order-form" class="btn btn-sm btn-warning font-weight-bold">
                                        <i class="fas fa-save mr-1"></i> {{ __('Save Sequence Order') }}
                                    </button>
                                @endif
                            </div>
                        </div>
                        <!-- /.card -->

                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    <!-- modal -->
    <div class="modal fade" id="modal-default">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">{{ __('New Category') }}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <!-- form start -->
                <form method="POST" action="{{ route('admin.news.category') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">

                        <div class="card-body">
                            <div class="form-group">
                                <label for="name">{{ __('Name') }}</label>
                                <input type="text" class="form-control" name="name" id="name" placeholder="Enter name" value="{{old('name')}}" required>
                                @error('name')
                                <span class="text-danger">
                            {{$message}}
                        </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="dzongkha_name">{{ __('Dzongkha Name (optional)') }}</label>
                                <input type="text" class="form-control" name="dzongkha_name" id="dzongkha_name" placeholder="e.g. རྒྱལ་ཡོངས།" value="{{old('dzongkha_name')}}">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">{{ __('Slug') }}</label><span class="size-alert">{{ __('( slug must be english & lowercase )') }}</span>
                                <input type="text" class="form-control" name="slug" id="slug" placeholder="Enter slug" value="{{old('slug')}}" required>
                                @error('slug')
                                <span class="text-danger">
                            {{$message}}
                        </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="image">{{ __('Image') }}</label> <span class="image-size-alert">{{ __('( image max size 270 x 141 )') }}</span>
                                <input type="file" class="form-control" name="image" id="image"  value="{{old('image')}}" >
                            </div>
                            <div class="form-group">
                                <label for="sort_order">{{ __('Menu Display Order') }}</label>
                                <input type="number" class="form-control" name="sort_order" id="sort_order" value="{{ old('sort_order', 0) }}" min="0">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">{{ __('Type') }}</label>
                                <select class="form-control" name="type" id="type">
                                    <option value="">{{ __('select') }}</option>
                                        <option value="{{__('home') }}">{{__('Home') }}</option>
                                        <option value="{{__('contact') }}">{{__('Contact') }}</option>
                                        <option value="{{__('news') }}">{{__('News') }}</option>
                                </select>
                                @error('type')
                                <span class="text-danger">
                            {{$message}}
                        </span>
                                @enderror
                            </div>

                        </div>
                        <!-- /.card-body -->

                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">{{ __('Close') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- Edit modal -->
    <div class="modal fade" id="modal-edit">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">{{ __('Edit Category') }}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <!-- form start -->
                <form  id="editform" method="POST" action="" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">

                        <div class="card-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">{{ __('Name') }}</label>
                                <input type="text" class="form-control" name="name" id="edit_name" placeholder="Enter name" value="{{old('name')}}" required>
                                @error('name')
                                <span class="text-danger">
                            {{$message}}
                        </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="edit_dzongkha_name">{{ __('Dzongkha Name (optional)') }}</label>
                                <input type="text" class="form-control" name="dzongkha_name" id="edit_dzongkha_name" placeholder="e.g. རྒྱལ་ཡོངས།" value="{{old('dzongkha_name')}}">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">{{ __('Slug') }}</label><span class="size-alert">{{ __('( slug must be english & lowercase )') }}</span>
                                <input type="text" class="form-control" name="slug" id="edit_slug" placeholder="Enter slug" value="{{old('slug')}}" required>
                                @error('slug')
                                <span class="text-danger">
                                    {{$message}}
                                </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="image">{{ __('Image') }}</label> <span class="image-size-alert">{{ __('( image max size 270 x 141 )') }}</span>
                                <input type="file" class="form-control" name="image" id="edit_image"  value="{{old('image')}}" >
                            </div>
                            <div class="form-group">
                                <label for="edit_sort_order">{{ __('Menu Display Order') }}</label>
                                <input type="number" class="form-control" name="sort_order" id="edit_sort_order" value="0" min="0">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">{{ __('Type') }}</label>
                                <select class="form-control" name="type" id="edit_type">
                                    <option value="">{{ __('select') }}</option>
                                    <option value="{{__('home') }}">{{__('Home') }}</option>
                                    <option value="{{__('contact') }}">{{__('Contact') }}</option>
                                    <option value="{{__('news') }}">{{__('News') }}</option>
                                </select>
                                @error('type')
                                <span class="text-danger">
                            {{$message}}
                        </span>
                                @enderror
                            </div>

                        </div>
                        <!-- /.card-body -->

                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">{{ __('Close') }}</button>
                        <button type="submit" class="btn btn-success">{{ __('Update') }}</button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

@endsection
@section('js_content')
    <script  type="text/javascript">
        $(document).ready(function (){
            $('.edit-item').each(function () {
                var container = $(this);
                var service = container.data('id');
                $('#edit-item_'+service).on('click',function () {
                    var categoryid = $('#edit-item_'+service).data('id');
                    var categoryname = $('#edit-item_'+service).data('name');
                    var categorydz = $('#edit-item_'+service).data('dzname');
                    var categoryslug = $('#edit-item_'+service).data('slug');
                    var categorytype = $('#edit-item_'+service).data('type');
                    var categoryorder = $('#edit-item_'+service).data('order');
                    $('#edit_name').val(categoryname);
                    $('#edit_dzongkha_name').val(categorydz);
                    $('#edit_slug').val(categoryslug);
                    $('#edit_type').val(categorytype);
                    $('#edit_sort_order').val(categoryorder || 0);

                    var editactionroute = "{{ URL::to('admin/news/category/update') }}"
                    $('#editform').attr('action', editactionroute+'/'+categoryid);

                })


            });

            function renumberCategoryRows() {
                $('#cat-sortable-body tr.cat-order-row').each(function (idx) {
                    $(this).find('.cat-row-idx').text(idx + 1);
                    $(this).find('.cat-order-input').val(idx + 1);
                });
            }

            $(document).on('click', '.cat-move-up', function () {
                var row = $(this).closest('tr.cat-order-row');
                var prev = row.prev('tr.cat-order-row');
                if (prev.length) {
                    row.insertBefore(prev);
                    renumberCategoryRows();
                }
            });

            $(document).on('click', '.cat-move-down', function () {
                var row = $(this).closest('tr.cat-order-row');
                var next = row.next('tr.cat-order-row');
                if (next.length) {
                    row.insertAfter(next);
                    renumberCategoryRows();
                }
            });

        });

    </script>

@endsection
