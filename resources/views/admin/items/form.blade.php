<div class="form-group">
    <label for="category_id">{{ __('Category') }}</label>
    <select id="category_id" name="category_id" class="form-control" required>
        <option value="">Select Category</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ old('category_id', $item->category_id ?? '') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="name">{{ __('Item Name') }}</label>
    <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $item->name ?? '') }}" required autofocus>
    @error('name')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="price">{{ __('Price (Rs.)') }}</label>
    <input id="price" name="price" type="number" step="0.01" class="form-control" value="{{ old('price', $item->price ?? '') }}" required>
    @error('price')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="description">{{ __('Description') }}</label>
    <textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $item->description ?? '') }}</textarea>
    @error('description')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="image_file">{{ __('Item Image (Max 2MB)') }}</label>
    <input id="image_file" name="image_file" type="file" class="form-control-file" accept="image/*">
    @error('image_file')
        <div class="text-danger">{{ $message }}</div>
    @enderror

    @if(isset($item) && $item->image)
        <div class="mt-3">
            <p class="text-muted">Current Image:</p>
            <img src="{{ Storage::url($item->image) }}" alt="Current Image" class="img-thumbnail" style="width: 100px; height: 100px;">
        </div>
    @endif
</div>

<div class="form-check">
    <input id="is_available" name="is_available" type="checkbox" class="form-check-input" {{ old('is_available', $item->is_available ?? true) ? 'checked' : '' }}>
    <label for="is_available" class="form-check-label">{{ __('Is Available Today?') }}</label>
    @error('is_available')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>