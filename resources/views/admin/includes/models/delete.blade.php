<div class="modal fade" id="delete" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel"> {{__('admin.Delete Item')}}</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ aurl($delete_url) }}" method="post">
                    @csrf
                    <input type="hidden" name="id" id="item_id_delete">
                    <div class="mb-3">
                        <p> {{__('admin.Are you sure to delete this Item')}}  </p>
                    </div>
                    <button type="submit" class="btn btn-danger">{{__('admin.Delete')}}</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{__('admin.Close')}}</button>
                </form>
            </div>
        </div>
    </div>
</div>
