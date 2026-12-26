@php($editing = isset($product))
<div class="form-grid">
    <label class="full"><span>Tên sản phẩm</span><input @class(['form-control', 'is-invalid' => $errors->has('name')]) name="name" value="{{ old('name', $product->name ?? '') }}" maxlength="100" required><small class="invalid-feedback">{{ $errors->first('name') }}</small></label>
    <label><span>Mã SKU</span><input @class(['form-control', 'text-uppercase', 'is-invalid' => $errors->has('sku')]) name="sku" value="{{ old('sku', $product->sku ?? '') }}" maxlength="20" placeholder="SP-1001" required><small class="invalid-feedback">{{ $errors->first('sku') }}</small></label>
    <label><span>Danh mục</span>
        <input @class(['form-control', 'is-invalid' => $errors->has('category')]) name="category" value="{{ old('category', $product->category ?? '') }}" list="product-categories" maxlength="50" placeholder="Chọn hoặc nhập danh mục" required>
        <datalist id="product-categories">
            @foreach ($categories as $category)
                <option value="{{ $category }}"></option>
            @endforeach
        </datalist>
        <small class="invalid-feedback">{{ $errors->first('category') }}</small>
    </label>
    <label><span>Giá bán (VNĐ)</span><input @class(['form-control', 'is-invalid' => $errors->has('price')]) type="number" name="price" value="{{ old('price', isset($product) ? (int) $product->price : '') }}" min="1000" step="1000" required><small class="invalid-feedback">{{ $errors->first('price') }}</small></label>
    <label><span>Tồn kho</span><input @class(['form-control', 'is-invalid' => $errors->has('stock')]) type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" min="0" required><small class="invalid-feedback">{{ $errors->first('stock') }}</small></label>
    <label class="full"><span>Trạng thái</span><select @class(['form-select', 'is-invalid' => $errors->has('status')]) name="status" required>@foreach (['Đang bán', 'Sắp hết', 'Ngừng bán'] as $status)<option value="{{ $status }}" @selected(old('status', $product->status ?? 'Đang bán') === $status)>{{ $status }}</option>@endforeach</select><small class="invalid-feedback">{{ $errors->first('status') }}</small></label>
    <label class="full"><span>Mô tả</span><textarea @class(['form-control', 'is-invalid' => $errors->has('description')]) name="description" rows="4" maxlength="240">{{ old('description', $product->description ?? '') }}</textarea><small class="invalid-feedback">{{ $errors->first('description') }}</small><small class="form-hint">Tối đa 240 ký tự.</small></label>
</div>
<div class="form-actions"><a class="btn btn-outline-secondary" href="{{ route('products.index') }}">Hủy</a><button class="btn btn-primary" type="submit">{{ $editing ? 'Lưu thay đổi' : 'Thêm sản phẩm' }}</button></div>
