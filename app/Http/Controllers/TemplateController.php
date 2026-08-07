<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Template;

class TemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $templates = Template::where('user_id', auth()->id())->get();
        $counter = 0;
        return view( 'user.templates.index', compact('templates', 'counter') );
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view( 'user.templates.create' );
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate( $request, [

			'title'          => 'required',
            'body'           => 'required',
            
        ] );

        $template               = new Template();
        $template->user_id      = auth()->id();
        $template->title        = $request->title;
        $template->body         = $request->body;
        $template->save();

        // success message
		$request->session()->flash( 'alert-success', 'Template has been Created successfully!' );

		// redirect back
		return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $template = Template::find($id);

        return view( 'user.templates.edit', compact('template') );
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate( $request, [

			'title'          => 'required',
            'body'           => 'required',
            
        ] );

        $template               = Template::find($id);
        $template->user_id      = auth()->id();
        $template->title        = $request->title;
        $template->body         = $request->body;
        $template->save();

        // success message
		$request->session()->flash( 'alert-success', 'Template has been Updated successfully!' );

		// redirect 
		return redirect()->route('template.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $template  = Template::find($id);
        $template->delete();
        // success message
        session()->flash( 'alert-success', 'Template has been Deleted successfully!' );
        
        return redirect()->back();
    }
}
