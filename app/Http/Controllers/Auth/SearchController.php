public function search(Request $request)
{
    $query = $request->input('q');

    $results = Equipment::where('nama', 'like', '%' . $query . '%')
                ->orWhere('deskripsi', 'like', '%' . $query . '%')
                ->get();

    return view('user.search', compact('results', 'query'));
}
