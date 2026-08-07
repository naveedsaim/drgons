<?php

namespace App\Http\Controllers;

use Illuminate\Support\Collection;
use App\Contact;
use Input;
use Carbon\Carbon;
use App\Group;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $contacts = Contact::with('group')->where('user_id', auth()->id())->get();
        $counter = 0;
        // dd($contacts);
        return view( 'user.contact.index', compact('contacts', 'counter') );
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $groups   = Group::where('user_id', auth()->id())->get();
        // dd($groups);
        return view( 'user.contact.create', compact('groups') );
    }
    public function upload()
    {
        $groups   = Group::where('user_id', auth()->id())->get();
        // dd($groups);
        return view( 'user.contact.upload', compact('groups') );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
        $request->merge([
            'phone_number'  =>  $this->makeInternalNumber($request->phone_number)
            ]);

            $rules = [

			'first_name'    => 'required',
			'last_name'     => 'required',
            'email'         => 'nullable|email',
            'phone_number'  => 'required|min:8|max:15',
            'fax_number'    => 'nullable|min:8|max:15',
            // 'country'       => 'required',
            
        ];

        $message = [

            'phone_number.required'  => 'The Provided Number is Invalid'
        ];
        
        $this->validate($request,$rules, $message);
        
        $contact                = new Contact();
        $contact->user_id       = auth()->id();
        $contact->first_name    = $request->first_name;
        $contact->last_name     = $request->last_name;
        $contact->email         = $request->email;
        // $contact->country_code  = '';
        $contact->phone_number  = $request->phone_number;
        $contact->fax_number  = $request->fax_number;
        $contact->group_id      = $request->group;
        $contact->save();

        // success message
		$request->session()->flash( 'alert-success', 'Contact has been Created successfully!' );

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

        $contact = Contact::find($id);
        $groups  = Group::where('user_id', auth()->id())->get();

        return view( 'user.contact.edit', compact('contact', 'groups') );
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
        $request->merge([
            'phone_number'  =>  $this->makeInternalNumber($request->phone_number)
            ]);

        $rules = [

            'first_name'   => 'required',
            'last_name'    => 'required',
            'email'        => 'nullable|email',
            'phone_number' => 'required|min:8|max:15',
            'fax_number'    => 'nullable|min:8|max:15',
            // 'group'        => 'required',
            // 'country'      => 'required',
            
        ];

        $message = [

            'phone_number.required'  => 'The Provided Number is Invalid'
        ];

        $this->validate($request,$rules, $message);

        $contact                = Contact::find($id);
        $contact->user_id       = auth()->id();
        $contact->first_name    = $request->first_name;
        $contact->last_name     = $request->last_name;
        $contact->email         = $request->email;
        // $contact->country_code  = '';
        $contact->phone_number  = $request->phone_number;
        $contact->fax_number  = $request->fax_number;
        $contact->group_id      = $request->group;
        $contact->save();

        // success message
		$request->session()->flash( 'alert-success', 'Contact has been Updated successfully!' );

		// redirect back
		return redirect()->route('contact.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $contact  = Contact::find($id);
        $contact->delete();
        // success message
        session()->flash( 'alert-success', 'Contact has been Deleted successfully!' );
        
        return redirect()->back();
    }

    public function importCsv(Request $request)
    {
        // validation
		$this->validate( $request, [
			'group' => 'required',//|unique:groups,name',
			'csv_file'  => 'required|mimetypes:text/csv,text/plain,text/tsv',
		] );
            
            
            $name = $request->file('csv_file')->getClientOriginalName();

            $relativePath = "assets/csv/";
        /**
        * Check if Directory is not Exist than Create one
        */
        if (!file_exists($relativePath)) {
            mkdir($relativePath, 0777, true);
        }
        $group_id = $request->group;

        $group          = Group::find($request->group);
        $group->user_id = auth()->id();

        if($request->file('csv_file')){
            $name               = md5(microtime()).'.'.$request->file('csv_file')->getClientOriginalExtension();
            $group->file_path   = $relativePath.$name;
            $request->file('csv_file')->move('assets/csv/', $name);
        }
        $group->save();
        $filepath = $relativePath.$name;
        $contacts = $this->readCsv( $filepath, $group_id );
        
        $result   =   $this->storecsv( $contacts);
        
		// success message
		$request->session()->flash( 'alert-success', 'File has been Uploaded successfully!' );

		// redirect back
		return redirect()->back();
    }

     /**
     * Whatever the number is, this method adds International Dial code
     * and country code and finally make number into a
     * internal number format.
     *
     * This method returns number with the size
     * of 12 for the United States
     *
     * @param string $number
     * @param string $country
     *
     * @return null|string
     */
    public function makeInternalNumber( $number, $country = 'US' )
    {
        $number         = $this->clearNumberFormatting( $number );
        $internalNumber = null;
        $size           = strlen( $number );

        if ( $country != 'US' ) {
            return $internalNumber;
        }
        // if number size is 12 just return it
        if ( $size == 12 and $this->startsWith( $number, '+1' ) ) {
            $internalNumber = $number;
        }
        // if number size is 11 then add + operator from the start
        if ( $size == 11 and $this->startsWith( $number, '1' ) ) {
            $internalNumber = '+' . $number;
        }
        // if number size is 10 then add +1 from the start
        if ( $size == 10 ) {
            $internalNumber = '+1' . $number;
        }

        return $internalNumber;
    }

    /**
     * Clean number formatting style
     *
     * @param string $number
     *
     * @return string
     */
    public function clearNumberFormatting( $number )
    {
        $cleanedNumber = str_replace( " ", "", $number );
        $cleanedNumber = str_replace( "-", "", $cleanedNumber );
        $cleanedNumber = str_replace( ")", "", $cleanedNumber );
        $cleanedNumber = str_replace( "(", "", $cleanedNumber );

        return $cleanedNumber;
    }

    public function startsWith ($string, $startString)
    {
       $len = strlen($startString);
       return (substr($string, 0, $len) === $startString);
    }

	/**
	 * Read the imported CSV file
	 *
	 * @param $filePath
	 *
	 * @return array
	 */
	public function readCsv( $filePath,  $group_id )
	{
		// read the file from directory
		$csv           = array_map( 'str_getcsv', file( $filePath ) );
		$colCount      = 0;
		$array_counter = 0;
		$inserts       = [];

		// read csv file,
        foreach ( $csv as $key => $value ) :
            
             $contacts = Contact::where('group_id',$group_id)->where('phone_number',$this->makeInternalNumber( $value[ 3 ] ))->count();
        
            
			if ($contacts==0 && strlen( $value[ 3 ] ) >= 10 ) :
				$colCount ++;

				$inserts[ $array_counter ][ 'user_id' ]    	    = auth()->id();
				$inserts[ $array_counter ][ 'first_name' ] 	    = ( isset( $value[ 0 ] ) ) ? $value[ 0 ] : null;
				$inserts[ $array_counter ][ 'last_name' ]  	    = ( isset( $value[ 1 ] ) ) ? $value[ 1 ] : null;
				$inserts[ $array_counter ][ 'email' ]     	    = ( isset( $value[ 2 ] ) ) ? $value[ 2 ] : null;
				$inserts[ $array_counter ][ 'phone_number' ]    =  $this->makeInternalNumber( $value[ 3 ] );
				$inserts[ $array_counter ][ 'group_id' ]   	    = $group_id;
				$inserts[ $array_counter ][ 'created_at' ] 	    = Carbon::now();
				$inserts[ $array_counter ][ 'updated_at' ] 	    = Carbon::now();
			endif; // end of fixer
            
			$array_counter ++;
		endforeach;
        
        return $inserts;
	}

	/**
	 * Save contacts
	 *
	 * @param array $contacts
	 *
	 * @return int
	 */
	public function storecsv( $contacts )
	{
		$savedContacts = new Collection;
		$contactsSaved = 0;

		foreach($contacts as $contact){
			try{
				$savedContacts->push(Contact::create($contact)); 
				$contactsSaved++;
			}catch(Exception $ex){
				\Log::info($ex->getMessage());
			}
		}
		$totalContacts = count( $contacts );
		return $totalContacts;
	}
}
