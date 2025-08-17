<form
    action="#"
    method="POST"
    wire:submit.prevent="createComment({{ $contract->id }})"
>
    <div class="form-group">
        <label for="description" class="sr-only">Your Message</label>
        <textarea
            class="form-control bg-light"
            id="description"
            rows="2"
            wire:model.defer="description"
        ></textarea>
    </div>
    <div class="d-flex justify-content-between align-items-center">
        <div class="form-check form-check-inline ml-1">
            <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
            <label class="form-check-label" for="inlineCheckbox1">Email Notification</label>
        </div>
        <div class="flex-fill mr-2 text-right">
            <a href="#" class="btn"><i class="fe fe-upload"></i></a>
            <a href="#" class="btn"><i class="fe fe-at-sign"></i></a>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>
</form>
