<?php

/**
 * ---------------------------------------------------------------------------
 * File: CbItemsController.php
 * Description: Handles CRUD operations for Cbitem resources, including creating,
 *              updating, deleting, and retrieving clipboard items for a user.
 *              It also handles sorting and updating use count for the items.
 * Author: gysnet
 * Created: 2025-05-10
 * Copyright: (c) 2025 gysnet All rights reserved.
 * ---------------------------------------------------------------------------
 */

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cbitem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CbItemsController extends Controller
{
    public function index()
    {
        Log::channel('custom')->info(__FUNCTION__ . ' START');

        try {
            $user = Auth::user();
            Log::channel('custom')->info(__FUNCTION__ . ' USER_INFO', ['user_id' => $user->id]);

            $cbitems = Cbitem::where('user_id', $user->id)
                             ->orderBy('disp_order', 'asc')
                             ->get();

            return response()->json(['list_data' => $cbitems]);
        } catch (\Exception $e) {
            Log::channel('custom')->error(__FUNCTION__ . ' エラー', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Internal Server Error'], 500);
        } finally {
            Log::channel('custom')->info(__FUNCTION__ . ' END');
        }
    }

    public function show($id)
    {
        Log::channel('custom')->info(__FUNCTION__ . ' START');

        try {
            $user = Auth::user();
            Log::channel('custom')->info(__FUNCTION__ . ' USER_INFO', ['user_id' => $user->id]);

            $cbitem = Cbitem::where('id', $id)->where('user_id', $user->id)->first();

            if (!$cbitem) {
                Log::channel('custom')->warning(__FUNCTION__ . ' データ無し');
                return response()->json(['message' => 'データが見つかりませんでした'], 404);
            }

            return response()->json(['data' => $cbitem]);
        } catch (\Exception $e) {
            Log::channel('custom')->error(__FUNCTION__ . ' エラー', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Internal Server Error'], 500);
        } finally {
            Log::channel('custom')->info(__FUNCTION__ . ' END');
        }
    }

    public function store(Request $request)
    {
        Log::channel('custom')->info(__FUNCTION__ . ' START');

        try {
            $user = Auth::user();
            Log::channel('custom')->info(__FUNCTION__ . ' USER_INFO', ['user_id' => $user->id]);

            $cur_count = Cbitem::where('user_id', $user->id)->count();

            if ($cur_count >= $user->max_cb_count) {
                Log::channel('custom')->warning(__FUNCTION__ . ' 登録数上限エラー');
                return response()->json(['error' => '登録数の上限に達しています'], 200);
            }

            $validated = $request->validate([
                'cb_text' => 'required|string|max:1000',
            ]);

            $validated['user_id'] = $user->id;
            $validated['use_count'] = 0;
            $maxOrder = Cbitem::where('user_id', $user->id)->max('disp_order');
            $validated['disp_order'] = $maxOrder !== null ? $maxOrder + 1 : 1;

            $addData = Cbitem::create($validated);

            return response()->json([
                'message' => '登録が完了しました',
                'data' => $addData,
            ]);
        } catch (\Exception $e) {
            Log::channel('custom')->error(__FUNCTION__ . ' エラー', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Internal Server Error'], 500);
        } finally {
            Log::channel('custom')->info(__FUNCTION__ . ' END');
        }
    }

    public function update(Request $request, $id)
    {
        Log::channel('custom')->info(__FUNCTION__ . ' START');

        try {
            $authUser = Auth::user();
            Log::channel('custom')->info(__FUNCTION__ . ' USER_INFO', ['user_id' => $authUser->id]);

            $cbitem = Cbitem::where('id', $id)->where('user_id', $authUser->id)->first();

            if (!$cbitem) {
                Log::channel('custom')->warning(__FUNCTION__ . ' 対象データ無し');
                return response()->json(['message' => '対象データがありません'], 403);
            }

            $validated = $request->validate([
                'cb_text' => 'required|string|max:1000',
            ]);

            $cbitem->update($validated);

            return response()->json([
                'message' => '更新が完了しました',
                'data' => $cbitem,
            ]);
        } catch (\Exception $e) {
            Log::channel('custom')->error(__FUNCTION__ . ' エラー', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Internal Server Error'], 500);
        } finally {
            Log::channel('custom')->info(__FUNCTION__ . ' END');
        }
    }

    public function destroy($id)
    {
        Log::channel('custom')->info(__FUNCTION__ . ' START');

        try {
            $authUser = Auth::user();
            Log::channel('custom')->info(__FUNCTION__ . ' USER_INFO', ['user_id' => $authUser->id]);

            $cbitem = Cbitem::where('id', $id)->where('user_id', $authUser->id)->first();

            if (!$cbitem) {
                Log::channel('custom')->warning(__FUNCTION__ . ' 対象データ無し');
                return response()->json(['message' => '対象データがありません'], 403);
            }

            $cbitem->forceDelete();

            return response()->json(['message' => '削除が完了しました']);
        } catch (\Exception $e) {
            Log::channel('custom')->error(__FUNCTION__ . ' エラー', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Internal Server Error'], 500);
        } finally {
            Log::channel('custom')->info(__FUNCTION__ . ' END');
        }
    }

    public function destroyAll()
    {
        Log::channel('custom')->info(__FUNCTION__ . ' START');

        try {
            $authUser = Auth::user();
            Log::channel('custom')->info(__FUNCTION__ . ' USER_INFO', ['user_id' => $authUser->id]);

            $cbItems = Cbitem::where('user_id', $authUser->id)->get();

            if ($cbItems->isNotEmpty()) {
                foreach ($cbItems as $cbItem) {
                    $cbItem->delete();
                }
                Log::channel('custom')->info(__FUNCTION__ . ' 全データ削除完了');
                return response()->json(['message' => '全てのデータが削除されました']);
            }

            Log::channel('custom')->warning(__FUNCTION__ . ' 対象データ無し');
            return response()->json(['message' => '削除対象のデータが存在しません'], 404);
        } catch (\Exception $e) {
            Log::channel('custom')->error(__FUNCTION__ . ' エラー', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Internal Server Error'], 500);
        } finally {
            Log::channel('custom')->info(__FUNCTION__ . ' END');
        }
    }

    public function updateDispOrder(Request $request)
    {
        Log::channel('custom')->info(__FUNCTION__ . ' START');

        try {
            $authUser = Auth::user();
            Log::channel('custom')->info(__FUNCTION__ . ' USER_INFO', ['user_id' => $authUser->id]);

            $sortedIds = $request->input('sorted_ids');

            if (!is_array($sortedIds)) {
                return response()->json(['message' => 'Invalid data'], 400);
            }

            foreach ($sortedIds as $index => $id) {
                Cbitem::where('id', $id)->update(['disp_order' => $index]);
            }

            return response()->json(['message' => '表示順を更新しました'], 200);
        } catch (\Exception $e) {
            Log::channel('custom')->error(__FUNCTION__ . ' エラー', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Internal Server Error'], 500);
        } finally {
            Log::channel('custom')->info(__FUNCTION__ . ' END');
        }
    }

    public function updateUseCount(Request $request)
    {
        Log::channel('custom')->info(__FUNCTION__ . ' START');

        try {
            $authUser = Auth::user();
            Log::channel('custom')->info(__FUNCTION__ . ' USER_INFO', ['user_id' => $authUser->id]);

            $itemId = $request->input('item_id');

            if (!$itemId) {
                Log::channel('custom')->warning(__FUNCTION__ . ' 項目ID無し');
                return response()->json(['message' => 'Invalid data'], 400);
            }

            $item = Cbitem::find($itemId);

            if (!$item) {
                Log::channel('custom')->warning(__FUNCTION__ . ' 対象項目無し');
                return response()->json(['message' => 'Item not found'], 404);
            }

            $item->increment('use_count');

            return response()->json(['message' => '使用回数を更新しました'], 200);
        } catch (\Exception $e) {
            Log::channel('custom')->error(__FUNCTION__ . ' エラー', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Internal Server Error'], 500);
        } finally {
            Log::channel('custom')->info(__FUNCTION__ . ' END');
        }
    }
}
