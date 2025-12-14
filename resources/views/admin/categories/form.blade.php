<div class="form-group">
    <label for="name">{{ __('Category Name') }}</label>
    <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $category->name ?? '') }}" required autofocus>
    @error('name')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="description">{{ __('Description') }}</label>
    <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $category->description ?? '') }}</textarea>
    @error('description')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="form-check">
    <input id="is_active" name="is_active" type="checkbox" class="form-check-input" {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}>
    <label for="is_active" class="form-check-label">{{ __('Is Active?') }}</label>
    @error('is_active')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>