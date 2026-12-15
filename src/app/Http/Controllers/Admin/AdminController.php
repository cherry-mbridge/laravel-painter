<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminUpdateRequest;
use App\Models\Admin;

class AdminController extends Controller
{
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $admin)
    {
        return view('admin.edit', ['admin' => $admin]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AdminUpdateRequest $request, Admin $admin)
    {
        $validated = $request->validated();

        logger()->info('管理者更新情報: ', $validated);

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        }

        $admin->fill($validated)->save();

        return back()->with('alert.success', '管理者情報を更新しました。');
    }
}
