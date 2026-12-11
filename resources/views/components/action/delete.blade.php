<div>
    <a data-id="form{{$id}}" type="button" id="btn-danger" class="btn btn-sm btn-secondary btn-delete" data-bs-toggle="tooltip" title="Hapus"><i style="font-size: 13px;" class="fa fa-trash"></i></a>
    <form  id="form{{$id}}" action="{{$action}}" method="post">
    @csrf
    @method('delete')
    </form>
</div>
