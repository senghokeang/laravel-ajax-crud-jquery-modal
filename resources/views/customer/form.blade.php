<div class="modal-header py-2 bg-secondary text-light">
    <h5 class="modal-title" style="font-weight: bold">
        {{ isset($customer) ? 'Edit' : 'New' }} Customer
    </h5>
</div>
<div class="modal-body">
    <form method="POST" id="frm" enctype="multipart/form-data" action="{{ url('/submit') }}">
        @csrf
        @method(isset($customer) ? 'PUT' : 'POST')
        <input type="hidden" value="{{ isset($customer) ? $customer->id : 0 }}" name="id" />
        <div class="row">
            <div class="col-md-6">
                <div class="required mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input id="name" name="name" type="text" class="form-control"
                        value="{{ isset($customer) ? $customer->name : '' }}" />
                </div>
                <div class="required mb-3">
                    <label for="gender" class="form-label">Gender</label>
                    <select id="gender" name="gender" class="form-select">
                        <option value="2" @if (isset($customer) ? $customer->gender : '' == 'Male') selected @endif>Male
                        </option>
                        <option value="1" @if (isset($customer) ? $customer->gender : '' == 'Female') selected @endif>Female
                        </option>
                    </select>
                </div>
                <div class="required  mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" name="email" type="text"
                        value="{{ isset($customer) ? $customer->email : '' }}" class="form-control">
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3 text-center">
                    <label class="form-label">Photo</label>
                    <div>
                        <input type="hidden" style="display: none" value="0" name="is_deleted_image"
                            id="is_deleted_image">
                        <img id="img_preview" style="width: 180px;height: 180px;cursor: pointer;"
                            class="img img-thumbnail" onerror="this.onerror=null;this.src='./default.png'"
                            src="{{ isset($customer) && $customer->image ? url('./storage/' . $customer->image) : url('./default.png') }}"
                            onclick="changeProfile()" />
                        <p>
                            <a href="javascript:changeProfile()" style="text-decoration: none;">
                                Change</a>  
                            <a href="javascript:removeProfile()" style="color: red;text-decoration: none;">Remove</a>
                        </p>
                        <input type="file" id="image" name="image" style="display: none;"
                            accept=".jpg,.jpeg,.bmp,.gif,.png,.webp" />
                    </div>
                </div>
            </div>
        </div>

    </form>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
        <i class="bi bi-x-lg"></i> Cancel
    </button>
    <button type="submit" class="btn btn-primary" form="frm">
        <i class="bi bi-floppy" style="padding-right: 3px;"></i>Save</button>
</div>