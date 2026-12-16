<?php

namespace App\Http\Controllers\Admin\Product;

use App\Contracts\Repositories\ColorRepositoryInterface;
use App\Http\Controllers\BaseController;
use App\Traits\PaginatorTrait;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ColorController extends BaseController
{
    use PaginatorTrait;

    public function __construct(
        private readonly ColorRepositoryInterface $colorRepo,
    )
    {
    }

    public function index(Request|null $request, string $type = null): View
    {
        return $this->getAddView($request);
    }

    public function getAddView(Request $request): View
    {
        $colors = $this->colorRepo->getListWhere(
            searchValue: $request->get('searchValue'),
            dataLimit: getWebConfig(name: 'pagination_limit')
        );
        return view('admin-views.product.color.view', compact('colors'));
    }

    public function add(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:colors,name',
            'code' => 'required|string|max:10|unique:colors,code',
        ]);

        $dataArray = [
            'name' => $request['name'],
            'code' => $request['code'],
        ];

        $this->colorRepo->add(data: $dataArray);

        ToastMagic::success(translate('color_added_successfully'));
        return back();
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'id' => 'required',
            'name' => 'required|string|max:100|unique:colors,name,' . $request['id'],
            'code' => 'required|string|max:10|unique:colors,code,' . $request['id'],
        ]);

        $dataArray = [
            'name' => $request['name'],
            'code' => $request['code'],
        ];

        $this->colorRepo->update(id: $request['id'], data: $dataArray);

        ToastMagic::success(translate('color_updated_successfully'));
        return back();
    }

    public function delete(Request $request): RedirectResponse
    {
        $this->colorRepo->delete(params: ['id' => $request['id']]);
        ToastMagic::success(translate('color_deleted_successfully'));
        return back();
    }
}
