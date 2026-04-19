<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Knowledgebase;

class KnowledgebaseController extends Controller
{
    public function categories(Request $request)
{
    $categories = DB::table('kb_categories')
        ->where('kbcategory_visibility', 1)
        ->select([
            'kbcategory_id as knowledgebase_article_group_id',
            'kbcategory_title as knowledgebase_article_group_name',
        ])
        ->orderBy('kbcategory_position')
        ->get();

    return response()->json($categories);
}
public function articles(Request $request)
{
    $articles = DB::table('knowledgebase')
        ->select([
            'knowledgebase_id as knowledgebase_article_id',
            'knowledgebase_title as knowledgebase_article_subject',
            'knowledgebase_text as knowledgebase_article_description',
            'knowledgebase_categoryid as knowledgebase_article_group_id',
        ])
        ->orderBy('knowledgebase_created', 'desc')
        ->get();

    return response()->json($articles);
}

    public function show(Request $request, $id)
    {
        $article = DB::table('knowledgebase')
            ->leftJoin('kb_categories', 'knowledgebase.knowledgebase_categoryid', '=', 'kb_categories.kbcategory_id')
            ->where('knowledgebase_id', $id)
            ->select([
                'knowledgebase_id', 'knowledgebase_title', 'knowledgebase_slug',
                'knowledgebase_text', 'knowledgebase_embed_video_id',
                'knowledgebase_embed_code', 'knowledgebase_created',
                'kbcategory_title as category_name',
            ])
            ->first();

        if (!$article) {
            return response()->json(['status' => 'error', 'message' => 'Article not found'], 404);
        }

        return response()->json(['status' => 'success', 'data' => $article]);
    }
}