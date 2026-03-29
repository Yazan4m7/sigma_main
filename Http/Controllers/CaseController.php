<?php

namespace App\Http\Controllers;

//require 'vendor/autoload.php';

use App\abutment;
use App\abutmentDeliveryRecord;
use App\discount;
use App\failureLog;
use App\implant;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Cache;
use App\client;
use App\material;
use App\JobType;
use App\sCase;
use App\file;
use App\note;
use App\job;
use App\invoice;
use App\impressionType;
use App\materialJobtype;
use App\tag;
use App\caseLog;
use App\User;
use App\lab;
use App\editLog;
use App\Http\Traits\helperTrait;
use Google\Auth\ApplicationDefaultCredentials;
use Google\Auth\HttpHandler\HttpHandlerFactory;
use Google\Auth\Middleware\AuthTokenMiddleware;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\HandlerStack;
use Firebase\JWT\JWT;
use function PHPUnit\Framework\isEmpty;


class CaseController extends Controller
{

    use helperTrait;

    /**
     * @param Request $request
     * @return $this
     */
    public function index(Request $request)
    {
//
//        $cases = sCase::query();
//
//        // Time Filtration
//        if ($request->from && $request->to) {
//            $from = $request->from ;
//            $to = $request->to ;
//        }
//        else {
//            $from = date('Y-m-d', strtotime('-30 days'));
//            $to = now()->toDateString();
//        }
//        $cases = $cases->orWhereBetween('actual_delivery_date', [ $from. ' 00:00:00', $to . ' 23:59:59']);
//
//        // Client Filtration
////        if ($request->doctor){
////            $cases=$cases->WhereNull("actual_delivery_date")->orWhereIn('doctor_id',$request->doctor);
////        }
//
//
//
//
//        if($request->doctor)
//        if (in_array( "all",$request->doctor   )) {
//                    $cases=$cases->orWhereNotNull("actual_delivery_date")
//                        ;
//            }
//            else{
//                $cases = $cases->orWhereNull("actual_delivery_date");
//                };
//
//
//            //$cases=$cases->orWhereNull("actual_delivery_date")->orWhereIn('doctor_id',$request->doctor)->orWhereNotNull("actual_delivery_date");
//
//
//        // Patient name Filtration
////        if ($request->patient_name) {
////            $cases = $cases->where('patient_name', 'like', '%' . $request->patient_name . '%');
////
////        }
//        $unfinishedCases=$cases->WhereIn('doctor_id', $request->doctor??[])->whereNull("actual_delivery_date");
//        $cases=$cases->WhereIn('doctor_id', $request->doctor ?? []);
//        $cases=$cases->merge($unfinishedCases)->paginate(20)->withQueryString();;
//        //$cases = $cases->orderByRaw('-`actual_delivery_date` ASC')->orderBy("initial_delivery_date",'asc')->paginate(20)->withQueryString();
//
////        $final = $cases->sortBy(function($item){
////            return array_search($item->status(), ['2', '1', '3']);
////        });
//       // $cases = DB::select($rawQuery);
//        //$cases = sCase::without(['implants','job_types','photos','discount','invoice','notes'])->hydrate($cases);
//        $selectedClients = $request->doctor;
//        $clients = client::without(['discounts','cases'])->get();

        if ($request->from && $request->to) {
        $from = $request->from ;
        $to = $request->to ;
    }
    else {
        $from = date('Y-m-d', strtotime('first day of this month'));
        $to = now()->toDateString();
    }

        if ($request->doctor && !in_array( "all",$request->doctor))
            $cases = sCase::whereBetween('created_at', [ $from. ' 00:00', $to . ' 23:59'])->whereIn('doctor_id',$request->doctor)->get();
        else
            $cases = sCase::whereBetween('created_at', [ $from. ' 00:00', $to . ' 23:59'])->get();

        $selectedClients = $request->doctor;
        $clients = client::all();
        return view ('cases.index',compact('cases','from','to','selectedClients','clients'));
        //return view ('cases.index',compact('cases','from','to','selectedClients','clients'))->with('patientName',$request->patient_name);
    }

    public function view($id, $stage = -2)
    {
        $case = sCase::findOrFail($id);
        $materials = material::all();
        $clients = client::where('active','!=',0)->get();
        $types = JobType::all();
        $impressionTypes = impressionType::all();
        $jobTypeMaterials = materialJobtype::all();
        $implants = implant::all();
        $abutments = abutment::all();
        $tags = tag::where('hidden',0)->get();
        $tagsAsArray = $case->tags->pluck('tag_id')->toArray();
        return view ('cases.viewOnly',compact('case','clients',
            'implants','abutments','materials', 'types','impressionTypes','tags','tagsAsArray','jobTypeMaterials','stage'));
    }
    // returns the view to create the case
    public function create()
    {
        $doctors = client::where('active','!=',0)->get();
        $materials = material::all();
        $types = JobType::all();
        $jobTypeMaterials = materialJobtype::all();
        $tags = tag::where('hidden',0)->get();
        $impressionTypes = impressionType::all();
        $implants = implant::all();
        $abutments = abutment::all();
        return view("cases.create",compact('doctors', 'materials','implants','abutments', 'types','jobTypeMaterials','tags','impressionTypes'));
    }
    // takes inputs and creates a new case
    public function returnCreate(Request $request)
    {
        DB::beginTransaction();

        /*
        *     CASE BASIC INFO
        */
        $case = new sCase();
        $case->case_id = $request->caseId1 . $request->caseId2 .$request->caseId3 . '_' . $request->caseId4;
        $case->patient_name = $request->patient_name;
        $case->doctor_id = $request->doctor;
        $case->impression_type = $request->impression_type;
        $case->initial_delivery_date = $request->delivery_date;
        $case->created_by = Auth()->user()->id;
        $case->save();



        /*  SAVING TAGS  */

        if ($request->tags)
        foreach($request->tags as $tag){
            $this->createTag($case,$tag);

         }
        //dd($request->repeat);
        /*  STORING JOBS */
        if ($request->repeat)
        foreach($request->repeat as $job){
            try {

            //if(!isset($job["units"])) continue;
            if(isset($job["units"])){
            $newJob = new job(['unit_num' => $job["units"],
                'type' =>$job["jobType"] ,
                'color'=>$job["color"],
                'style'=>$job["style"] ?? 'None',
                'abutment'=>$job["abutment"] ?? '0',
                'implant'=>$job["implant"] ?? '0',
                'material_id'=> $job["material_id"],
                'case_id' => $case->id ,
                'doctor_id' =>$request->doctor,
                'stage'=>1]);
            $newJob->save();
            $newJob->unit_price = material::FindOrFail($job["material_id"])->price   - ($this->getDiscount($newJob,$case)/count(explode(',',$newJob->unit_num)));
            $newJob->save();
            } if (isset($job['abutments']))
            { // dd($job);
                foreach ($job['abutments'] as $abut) {
                    $record = new abutmentDeliveryRecord();
                    $record->case_id = $case->id;
                    $record->job_id = $newJob->id;
                    $record->abutment_id = $abut["abutment"] ?? '0';
                    $record->implant_id = $abut["implant"]?? '0';
                    $record->code = $abut["abutmentCode"]?? '0';
                    $units = implode(',', $abut["abutmentUnits"]?? [0]);
                    $record->units = $units;
                    $record->qty = count($abut["abutmentUnits"]??[]);
                    $record->remaining_qty = count($abut["abutmentUnits"]??[]);
                     if ($record->abutment_id != '0')
                    $record->save();
                }
            }


//                foreach ($job as $abutment)
//                $record = new abutmentDeliveryRecord();
//                $record->case_id = $case->id;
//                $record->job_id = $newJob->id;
//                $record->abutment_id = $abutment["abutment"] ?? '0';
//                $record->implant_id = $abutment["implant"]?? '0';
//                $record->code = $abutment["abutmentCode"]?? '0';
//                $record->units = implode(',',$abutment["abutmentUnits"]?? [0]) ;
//                 if ($record->abutment_id != '0')
//                $record->save();


            /*  STORING Abutments Records */
//            if($request->repeat[1])
//            {
//                foreach($request->repeat[1] as $abutmentRow)
//                {
//                    foreach($abutmentRow as $abut ) {
//
//
//                        $record = new abutmentDeliveryRecord();
//                        $record->case_id = $case->id;
//                        $record->job_id = $newJob->id;
//                        $record->abutment_id = $abut["abutment"];
//                        $record->implant_id = $abut["implant"];
//                        $record->code = $abut["abutmentCode"];
//                        $record->units = implode(',',$abut["abutmentUnits"]);
//                        $record->save();
//                    }
//
//                }
//            }

            } catch (\Exception $e) {
                $request->flash();

                return back()->with('error',"One of the jobs is missing 1 or more properties! enter them or delete the jobs" );
            }
            if(isset($newJob))
            if($newJob->material->id != 6)
            {
                $newJob->implant =null;
                $newJob->abutment =null;
                $newJob->save();
            }
        }


        /*
        *     STORING IMAGES
        */

        if($files=$request->file('images')){

            foreach($files as $file){
                $name=$file->getClientOriginalName();
                $file->move('caseImages/'.$case->id .'/',$name);


                $newFile = new file();
                $newFile->path = 'caseImages/'.$case->id .'/'.$name;
                $newFile->case_id = $case->id;
                $newFile->added_by = Auth()->user()->id;
                $newFile->save();

            }
            $this->createTag($case,2);
            }

        if(isset($request->discountCB)){
            $discount = new discount();
            $discount->discount = $request->discount_amount;
            $discount->case_id = $case->id;
            $discount->reason = $request->discount_reason;
            $discount->save();

            if ($discount->discount ==0) $discount->delete();
        }

        /*
        *     SAVING THE NOTE
        */

        if($request->note){
        $note = new note();
        $note->case_id = $case->id;
        $note->note = $request->note;
        $note->written_by =  Auth()->user()->id;
        $note->save();
            $this->createTag($case,5);
        }

        //DB::rollBack();
        DB::commit();

        return back()->with('success',"Case Saved Successfully!" );
    }

    public function returnEdit($id){
        $case = sCase::findOrFail($id);
        $materials = material::all();
        $clients = client::where('active','!=',0)->get();
        $types = JobType::all();
        $impressionTypes = impressionType::all();
        $jobTypeMaterials = materialJobtype::all();
        $tags = tag::where('hidden',0)->get();
        $tagsAsArray = $case->tags->pluck('tag_id')->toArray();
        $stage = -2;
        $implants = implant::all();
        $abutments = abutment::all();
        return view('cases.edit-case',compact('case','clients','implants','abutments', 'materials', 'types','impressionTypes','tags','tagsAsArray','jobTypeMaterials','stage'));
    }

    public function edit(Request $request)
    {
       //dd($request);

        $debug = "";
        $doctor = client::where('id', $request->doctor)->first();
        $case = sCase::where('id', $request->id)->first();
        $permissions = Cache::get('user'.Auth()->user()->id);

       // if ($this->isCaseFinished($case->id))
       // abort(403, "Editing completed cases currently disabled - 12012022");

        if (isset($case->actual_delivery_date))
            if(!Auth()->user()->is_admin && !$permissions->contains('permission_id', 115))
            return back()->with('error',"You're not authorized to edit completed cases" );

        if (!$doctor) {
            return back()->with('error',"Doctor not found" );
        }
        $transaction = DB::transaction(function () use ($request, $doctor) {
            $case = sCase::where('id', $request->id)->first();
            if (!$case) {
                return false;
            }
            $case->case_id = $request->caseId1 . $request->caseId2 . $request->caseId3 . '_' . $request->caseId4;
            $case->patient_name = $request->patient_name;
            $case->doctor_id = $request->doctor;
            $case->impression_type = $request->impression_type;
            $case->initial_delivery_date = $request->delivery_date;

            $jobsLeftInTheForm = array();
            if ($request->repeat)
            foreach($request->repeat as $job) {
                $jobId = $job["job_id"];

                array_push($jobsLeftInTheForm, $jobId);
                if (isset($job["material_id" . $jobId])) {
                $job2 = job::where('id', $jobId)->first();
                $job2->update(['unit_num' => $job["units" . $jobId], 'type' => $job["jobType" . $jobId],
                    'color' => $job["color" . $jobId] ?? 'None', 'style' => $job["style" . $jobId] ?? 'None',
                    'abutment' => $job["abutment" . $jobId] ?? '0', 'implant' => $job["implant" . $jobId] ?? '0',
                    'material_id' => $job["material_id" . $jobId], 'doctor_id' => $request->doctor,
                ]);
                $job2->unit_price = material::FindOrFail($job["material_id" . $jobId])->price - ($this->getDiscount($job2,$case)/count(explode(',',$job2->unit_num)));
                $job2->save();
            }else {
                    $job2 = job::where('id', $jobId)->first();
                    $job2->update(['unit_num' => $job["units" . $jobId], 'type' => $job["jobType" . $jobId], 'color' => $job["color" . $jobId], 'style' => $job["style" . $jobId] ?? 'None', 'abutment' => null, 'implant' => null, 'material_id' => $job["material_id" . $jobId], 'doctor_id' => $request->doctor]);
                    $job2->unit_price = material::FindOrFail($job["material_id" . $jobId])->price - ($this->getDiscount($job2,$case)/count(explode(',',$job2->unit_num)));
                    $job2->save();
                }
                }
            //dd( $case->jobs()->whereNotIn('id',$jobsLeftInTheForm)->get());
            // if no jobs left in the repeater, delete all jobs
           // if(!$request->repeat)
            //$case->jobs()->delete();
           // else
            // delete jobs and that was deleted using the "delete" repeater btn
                foreach ( $case->jobs()->whereNotIn('id',$jobsLeftInTheForm)->get() as $job)
                {
                    abutmentDeliveryRecord::where('job_id',$job->id)->delete();
                    //$job->abutmentDelivery->each->delete();
                    $job->delete();
                }


            /*
            *   NEW JOBS
            */
            $i=0;
           // dd($request->repeat2);
            if ($request->repeat2)
                foreach($request->repeat2 as $job){
                if (isset($job["units"])) {
                    $i++;

                    $newJob = new job();
                    $newJob->unit_num = $job["units"];
                    $newJob->type = $job["jobType"];
                    $newJob->color = $job["color"]?? 'None';
                    $newJob->style = $job["style"] ?? 'None';
                    $newJob->abutment = $job["abutment"] ?? '0';
                    $newJob->implant = $job["implant"] ?? '0';
                    $newJob->material_id = $job["material_id"];
                    $newJob->case_id = $case->id;

                    $newJob->save();
                    $newJob->unit_price = material::FindOrFail($job["material_id"])->price - ($this->getDiscount($newJob, $case) / count(explode(',', $newJob->unit_num)));
                    if ($this->isCaseFinished($case->id)) {
                        $newJob->stage = -1;
                        $newJob->save();
                    }
//                    else if (!isset($job['autoStageDetect']) && isset($job["newJobStage"]) && $job["newJobStage"] != 0) {
//                        $newJob->stage = $job["newJobStage"];
//                       // dd($job["newJobStage"]);
//
//
                    else {
                        $newJob->stage = $this->lowestJobStageApplicable($newJob, $case->id);
                        $newJob->save();
                    }

                    if (isset($job['abutments']))
                    {
                        foreach ($job['abutments'] as $abut) {
                            $record = new abutmentDeliveryRecord();
                            $record->case_id = $case->id;
                            $record->job_id = $newJob->id;
                            $record->abutment_id = $abut["abutment"] ?? '0';
                            $record->implant_id = $abut["implant"]?? '0';
                            $record->code = $abut["abutmentCode"]?? '0';
                            $units = implode(',', $abut["abutmentUnits"]?? [0]);
                            $record->units = $units;
                            $record->qty = count($abut["abutmentUnits"]??[]);
                            $record->remaining_qty = count($abut["abutmentUnits"]??[]);
                            if ($record->abutment_id != '0')
                                $record->save();
                        }
                    }
                    if($newJob->material->teeth_or_jaw == 1)
                    {
                        $newJob->implant =null;
                        $newJob->abutment =null;
                        $newJob->save();
                    }
                    foreach($case->jobs as $jobItem)
                        if($jobItem->stage == $newJob->stage){
                            $jobItem->assignee = null;
                            $jobItem->delivery_accepted = null;
                           // $jobItem->save();
                        }
                     }


            }


            if(isset($request->discountCB)){
                $discount = discount::where('case_id',$case->id)->first() ?? new discount();
                $discount->discount = $request->discount_amount;
                $discount->case_id = $case->id;
                $discount->reason = $request->discount_reason;
                $discount->save();
                if ($discount->discount ==0) $discount->delete();
            } else if(isset($case->discount))
                discount::where('case_id', $case->discount->case_id)->forceDelete();

                if($request->newNote){
                    $note = new note();
                    $note->case_id = $case->id;
                    $note->note = $request->newNote;
                    $note->written_by =  Auth()->user()->id;
                    $note->save();
                    $this->createTag($case,5);
                }


            if ($request->tags)
            {
                //caseTag::where('case_id', $request->id)->delete();
                foreach($request->tags as $tag) {
                    $this->createTag($case,$tag);
                }
            }
            if($files=$request->file('images')){

                foreach($files as $file){
                    $name=$file->getClientOriginalName();
                    $file->move('caseImages/'.$case->id .'/',$name);


                    $newFile = new file();
                    $newFile->path = 'caseImages/'.$case->id .'/'.$name;
                    $newFile->case_id = $case->id;
                    $newFile->added_by = Auth()->user()->id;
                    $newFile->save();
                }
                $this->createTag($case,2);
            }
            $case->save();
            return true;
        });
        if ($transaction) {
            if (isset($case->invoice)){
            $this->reflectCaseChanges($request->id);
                $debug = "invoice updated";
            }
            return back()->with('success', 'Case has been updated successfully ');
        } else {
            return back()->with('error', 'Something went wrong');
        }
    }

    public function reflectCaseChanges($caseId){
        $case = sCase::where('id',$caseId)->first();
        if(!$case) return back()->with('error', 'Case was not found while reflecting changes, err004');

        $oldInvoiceAmount = $case->invoice->amount;
        $invoiceAmount = 0;
        foreach($case->jobs as $job) {
            if($job->is_repeat == 1 || $job->is_repeat == '1' || $job->is_modification == 1 || $job->is_modification == '1')
                continue;
            $jobPrice = (count(explode(',',$job->unit_num)) * $job->material->price) - $this->getDiscount($job,$case);
            $invoiceAmount += $jobPrice;
        }
                $invoice = invoice::where('case_id',$caseId)->first();
            if(isset($case->discount))
            {
                $invoice->amount_before_discount =$invoiceAmount;
                $invoice->amount =$invoiceAmount - $case->discount->discount;
            }
            else
            {
                $invoice->amount =$invoiceAmount;
                $invoice->amount_before_discount =$invoiceAmount;
            }
            $invoice->doctor_id = $case->doctor_id;
            $invoice->save();

            // if case is delivered, adjust doctor balance accordingly
            if ($invoice->status ==1){
            $doctor = client::findOrFail($case->doctor_id);
            $doctor->balance -= $oldInvoiceAmount;
            $doctor->balance +=  $invoice->amount;
            $doctor->save();
            }
    }

    public function addNote(Request $request){
        $note = new note();
        $note->case_id = $request->case_id_for_note;
        $note->note = $request->newNote;
        $note->written_by =  Auth()->user()->id;
        $note->save();
        $case = sCase::findOrFail($request->case_id_for_note);
        $this->createTag($case,5);
        return back()->with('success', 'Note added successfully ');
    }

    public function moveJobsToNextStage(Request $request){
        $case = sCase::where('id', $request->case_id)->first();
        if (!$case) {
            return back()->with('Case Not found');
        }
    }

    public function employeeDashboard($stage){

        $drivers = User::whereHas('permissions', function ($q) {
            $q->whereIn('permission_id',array(8));
        })->orWhere("is_admin",1)->get();

        // Delivery dashboard
        if($stage== 8) {
            $jobs =job::select('case_id','assignee','delivery_accepted','stage')->whereIn("stage",[8,-1])->distinct()->get();
            //->where('voucher_status','!=',4)
                $activeCases = sCase::whereIn('id', $jobs->where("delivery_accepted", Auth()->user()->id)->where('stage',8)->pluck("case_id")->toArray())->whereNull("voucher_recieved_by")->get();
                $waitingCases = sCase::whereIn('id', $jobs->where('assignee', Auth()->user()->id)->whereNull("delivery_accepted")->where('stage',8)->pluck("case_id")->toArray())->whereNull("voucher_recieved_by")->get();
                $deliveredCases = sCase::whereIn('id', $jobs->whereNull('assignee')->where("delivery_accepted", Auth()->user()->id)->where('stage',-1)->pluck("case_id")->toArray())->whereNull("voucher_recieved_by")->get();
            return view ('delivery.driver-dashboard',compact('activeCases','waitingCases','jobs','stage','drivers','deliveredCases'));
        }


        $jobs = job::select('case_id','assignee')->where("stage",$stage)->distinct()->get();
        $activeCases = sCase::whereIn('id',$jobs->where("assignee",Auth()->user()->id )->pluck("case_id")->toArray())->get();
        if ($stage == 1 )
        $waitingCases = sCase::doesntHave('jobs')->orWhereIn('id',$jobs->whereNull("assignee")->pluck("case_id")->toArray())->get();
        else
         $waitingCases = sCase::WhereIn('id',$jobs->whereNull("assignee")->pluck("case_id")->toArray())->get();

        if (!$activeCases && !$waitingCases) {
            return back()->with('No Cases found for you :)');
        }

        if($stage == 7){
            $drivers = User::whereHas('permissions', function ($q) {
                $q->whereIn('permission_id',array(8));
            })->orWhere("is_admin",1)->get();
            return view ('generic.emp-cases',compact('activeCases','waitingCases','stage','jobs','drivers'));
        }
        if ($stage == 2){
            $labs = lab::all();
            return view ('generic.emp-cases',compact('activeCases','waitingCases','stage','jobs','drivers','labs'));
        }

        return view ('generic.emp-cases',compact('activeCases','waitingCases','stage','jobs','drivers'));
    }

     public function adminDashboard()
    {
        $permissions = Cache::get('user'.Auth()->user()->id);

        $jobs = job::select('case_id', 'stage', 'assignee', 'delivery_accepted')->distinct()->get();
        if (Auth()->user()->is_admin == 1 || ($permissions && $permissions->contains('permission_id', 122))) {
            $aDesign = sCase::whereIn('id', $jobs->where("stage", 1)->whereNotNull("assignee")->pluck("case_id")->toArray())->get();
            $aMilling = sCase::whereIn('id', $jobs->where("stage", 2)->whereNotNull("assignee")->pluck("case_id")->toArray())->get();
            $aPrinting = sCase::whereIn('id', $jobs->where("stage", 3)->whereNotNull("assignee")->pluck("case_id")->toArray())->get();
            $aSintering = sCase::whereIn('id', $jobs->where("stage", 4)->whereNotNull("assignee")->pluck("case_id")->toArray())->get();
            $aPressing = sCase::whereIn('id', $jobs->where("stage", 5)->whereNotNull("assignee")->pluck("case_id")->toArray())->get();
            $aFinishing = sCase::whereIn('id', $jobs->where("stage", 6)->whereNotNull("assignee")->pluck("case_id")->toArray())->get();
            $aQC = sCase::whereIn('id', $jobs->where("stage", 7)->whereNotNull("assignee")->pluck("case_id")->toArray())->get();
            $aDelivery = sCase::whereIn('id', $jobs->where("stage", 8)->WhereNotNull('delivery_accepted')->pluck("case_id")->toArray())->get();
        }
        else
        {
            $aDesign = sCase::whereIn('id', $jobs->where("stage", 1)->where("assignee",Auth()->user()->id)->pluck("case_id")->toArray())->get();
            $aMilling = sCase::whereIn('id', $jobs->where("stage", 2)->where("assignee",Auth()->user()->id)->pluck("case_id")->toArray())->get();
            $aPrinting = sCase::whereIn('id', $jobs->where("stage", 3)->where("assignee",Auth()->user()->id)->pluck("case_id")->toArray())->get();
            $aSintering = sCase::whereIn('id', $jobs->where("stage", 4)->where("assignee",Auth()->user()->id)->pluck("case_id")->toArray())->get();
            $aPressing = sCase::whereIn('id', $jobs->where("stage", 5)->where("assignee",Auth()->user()->id)->pluck("case_id")->toArray())->get();
            $aFinishing = sCase::whereIn('id', $jobs->where("stage", 6)->where("assignee",Auth()->user()->id)->pluck("case_id")->toArray())->get();
            $aQC = sCase::whereIn('id', $jobs->where("stage", 7)->where("assignee",Auth()->user()->id)->pluck("case_id")->toArray())->get();
            $aDelivery = sCase::whereIn('id', $jobs->where("stage", 8)->Where('delivery_accepted',Auth()->user()->id)->pluck("case_id")->toArray())->get();
        }

        $wDesign = sCase::doesntHave('jobs')->orWhereIn('id',$jobs->where("stage",1)->whereNull("assignee")->pluck("case_id")->toArray())->get();
        $wMilling = sCase::whereIn('id',$jobs->where("stage",2)->whereNull("assignee")->pluck("case_id")->toArray())->get();
        $wPrinting = sCase::whereIn('id',$jobs->where("stage",3)->whereNull("assignee")->pluck("case_id")->toArray())->get();
        $wSintering = sCase::whereIn('id',$jobs->where("stage",4)->whereNull("assignee")->pluck("case_id")->toArray())->get();
        $wPressing = sCase::whereIn('id',$jobs->where("stage",5)->whereNull("assignee")->pluck("case_id")->toArray())->get();
        $wFinishing = sCase::whereIn('id',$jobs->where("stage",6)->whereNull("assignee")->pluck("case_id")->toArray())->get();
        $wQC = sCase::whereIn('id',$jobs->where("stage",7)->whereNull("assignee")->pluck("case_id")->toArray())->get();
        $wDelivery = sCase::whereIn('id',$jobs->where("stage",8)->WhereNull('delivery_accepted')->pluck("case_id")->toArray())->get();


        $drivers = User::whereHas('permissions', function ($q) {
        $q->whereIn('permission_id',array(8));
        })->get();
        $labs = lab::all();
        $activeOuterTab = $_COOKIE['activeOuterTab'] ?? "";



        return view('cases.admin-dashboard',compact
        ('jobs','labs','wDesign','aDesign',
            'wMilling' ,'aMilling','wPrinting', 'aPrinting',
            'wSintering','aSintering','wPressing','aPressing',
            'wFinishing','aFinishing','wQC','aQC','wDelivery',
            'aDelivery','drivers','activeOuterTab',

            'permissions'));
    }
     public function adminDashboard_v2()
    {
        $permissions = Cache::get('user'.Auth()->user()->id);

        $jobs = job::select('case_id', 'stage', 'assignee', 'delivery_accepted')->distinct()->get();
        if (Auth()->user()->is_admin == 1 || ($permissions && $permissions->contains('permission_id', 122))) {
            $aDesign = sCase::whereIn('id', $jobs->where("stage", 1)->whereNotNull("assignee")->pluck("case_id")->toArray())->get();
            $aMilling = sCase::whereIn('id', $jobs->where("stage", 2)->whereNotNull("assignee")->pluck("case_id")->toArray())->get();
            $aPrinting = sCase::whereIn('id', $jobs->where("stage", 3)->whereNotNull("assignee")->pluck("case_id")->toArray())->get();
            $aSintering = sCase::whereIn('id', $jobs->where("stage", 4)->whereNotNull("assignee")->pluck("case_id")->toArray())->get();
            $aPressing = sCase::whereIn('id', $jobs->where("stage", 5)->whereNotNull("assignee")->pluck("case_id")->toArray())->get();
            $aFinishing = sCase::whereIn('id', $jobs->where("stage", 6)->whereNotNull("assignee")->pluck("case_id")->toArray())->get();
            $aQC = sCase::whereIn('id', $jobs->where("stage", 7)->whereNotNull("assignee")->pluck("case_id")->toArray())->get();
            $aDelivery = sCase::whereIn('id', $jobs->where("stage", 8)->WhereNotNull('delivery_accepted')->pluck("case_id")->toArray())->get();
        }
        else
        {
            $aDesign = sCase::whereIn('id', $jobs->where("stage", 1)->where("assignee",Auth()->user()->id)->pluck("case_id")->toArray())->get();
            $aMilling = sCase::whereIn('id', $jobs->where("stage", 2)->where("assignee",Auth()->user()->id)->pluck("case_id")->toArray())->get();
            $aPrinting = sCase::whereIn('id', $jobs->where("stage", 3)->where("assignee",Auth()->user()->id)->pluck("case_id")->toArray())->get();
            $aSintering = sCase::whereIn('id', $jobs->where("stage", 4)->where("assignee",Auth()->user()->id)->pluck("case_id")->toArray())->get();
            $aPressing = sCase::whereIn('id', $jobs->where("stage", 5)->where("assignee",Auth()->user()->id)->pluck("case_id")->toArray())->get();
            $aFinishing = sCase::whereIn('id', $jobs->where("stage", 6)->where("assignee",Auth()->user()->id)->pluck("case_id")->toArray())->get();
            $aQC = sCase::whereIn('id', $jobs->where("stage", 7)->where("assignee",Auth()->user()->id)->pluck("case_id")->toArray())->get();
            $aDelivery = sCase::whereIn('id', $jobs->where("stage", 8)->Where('delivery_accepted',Auth()->user()->id)->pluck("case_id")->toArray())->get();
        }

        $wDesign = sCase::doesntHave('jobs')->orWhereIn('id',$jobs->where("stage",1)->whereNull("assignee")->pluck("case_id")->toArray())->get();
        $wMilling = sCase::whereIn('id',$jobs->where("stage",2)->whereNull("assignee")->pluck("case_id")->toArray())->get();
        $wPrinting = sCase::whereIn('id',$jobs->where("stage",3)->whereNull("assignee")->pluck("case_id")->toArray())->get();
        $wSintering = sCase::whereIn('id',$jobs->where("stage",4)->whereNull("assignee")->pluck("case_id")->toArray())->get();
        $wPressing = sCase::whereIn('id',$jobs->where("stage",5)->whereNull("assignee")->pluck("case_id")->toArray())->get();
        $wFinishing = sCase::whereIn('id',$jobs->where("stage",6)->whereNull("assignee")->pluck("case_id")->toArray())->get();
        $wQC = sCase::whereIn('id',$jobs->where("stage",7)->whereNull("assignee")->pluck("case_id")->toArray())->get();
        if (Auth()->user()->is_admin || $permissions->contains('permission_id', 129) )
        $wDelivery = sCase::whereIn('id',$jobs->where("stage",8)->WhereNull('delivery_accepted')->pluck("case_id")->toArray())->get();
        else
        $wDelivery = sCase::whereIn('id',$jobs->where("stage",8)->WhereNull('delivery_accepted')->Where('assignee',Auth()->user()->id)->pluck("case_id")->toArray())->get();
//        $from = today()->subDay(1)->toDateString() . ' 00:00';
//        $to = today()->toDateString() . ' 23:59';
//        $cCasesLogs = caseLog::where(['is_completion' =>1])->whereBetween('created_at', [$from, $to])->select(['case_id','created_at']);
//        $waitingActiveCompleted = array (
//            array("Design",$wDesign->count(),$aDesign->count(),$cCasesLogs->where('stage',1)->distinct('case_id')->get()->count()),
//            array("Milling",$wMilling->count(),$aMilling->count(),$cCasesLogs->where('stage',2)->distinct('case_id')->get()->count()),
//            array("Printing",$wPrinting->count(),$aPrinting->count(),$cCasesLogs->where('stage',3)->distinct('case_id')->get()->count()),
//            array("Sintering",$wSintering->count(),$aSintering->count(),$cCasesLogs->where('stage',4)->distinct('case_id')->get()->count()),
//            array("Pressing",$wPressing->count(),$aPressing->count(),$cCasesLogs->where('stage',5)->distinct('case_id')->get()->count()),
//            array("Finishing",$wFinishing->count(),$aFinishing->count(),$cCasesLogs->where('stage',6)->distinct('case_id')->get()->count()),
//            array("QC",$wQC->count(),$aQC->count(),$cCasesLogs->where('stage',7)->distinct('case_id')->get()->count()),
//            array("Delivery",$wDelivery->count(),$aDelivery->count(),$cCasesLogs->where('stage',8)->distinct('case_id')->get()->count()),
//        );

        //$activeTabIdForCharts = $this->getActiveTab();
        $drivers = User::whereHas('permissions', function ($q) {
            $q->whereIn('permission_id',array(8));
        })->get();
        $labs = lab::all();
        $activeOuterTab = $_COOKIE['activeOuterTab'] ?? "";



        return view('cases.admin-dashboardv2',compact
        ('jobs','labs','wDesign','aDesign',
            'wMilling' ,'aMilling','wPrinting', 'aPrinting',
            'wSintering','aSintering','wPressing','aPressing',
            'wFinishing','aFinishing','wQC','aQC','wDelivery',
            'aDelivery','drivers','activeOuterTab',

            'permissions'));
    }

    public function numOfCasesBefore($dayToSubtract, $cases){
        return $cases->whereBetween('created_at', [today()->subDays($dayToSubtract)->toDateString(). ' 00:00', today()->subDay($dayToSubtract-1)->toDateString() . ' 23:59'])->count();

    }

    public function getCasesCompletedIn7Dys($casesLogs){

       // dd($casesLogs->whereBetween('created_at', [today()->subDay(7)->toDateString() . ' 00:00' ,today()->subDay(0)->toDateString() . ' 23:59'])->distinct('case_id')->get()->count());
       $ar = array(
           array ("Design",
            $casesLogs->where('stage',1)->whereBetween('created_at', [today()->subDay(7)->toDateString() . ' 00:00' ,today()->subDay(6)->toDateString() . ' 23:59'])->distinct('case_id')->get()->count(),
           $casesLogs->where('stage',1)->whereBetween('created_at', [today()->subDay(7)->toDateString() . ' 00:00' ,today()->subDay(5)->toDateString() . ' 23:59'])->distinct('case_id')->get()->count(),
           $casesLogs->where('stage',1)->whereBetween('created_at', [today()->subDay(7)->toDateString() . ' 00:00' ,today()->subDay(4)->toDateString() . ' 23:59'])->distinct('case_id')->get()->count(),
           $casesLogs->where('stage',1)->whereBetween('created_at', [today()->subDay(7)->toDateString() . ' 00:00' ,today()->subDay(3)->toDateString() . ' 23:59'])->distinct('case_id')->get()->count(),
           $casesLogs->where('stage',1)->whereBetween('created_at', [today()->subDay(7)->toDateString() . ' 00:00' ,today()->subDay(2)->toDateString() . ' 23:59'])->distinct('case_id')->get()->count(),
           $casesLogs->where('stage',1)->whereBetween('created_at', [today()->subDay(7)->toDateString() . ' 00:00' ,today()->subDay(1)->toDateString() . ' 23:59'])->distinct('case_id')->get()->count(),
           $casesLogs->where('stage',1)->whereBetween('created_at', [today()->subDay(7)->toDateString() . ' 00:00' ,today()->subDay(0)->toDateString() . ' 23:59'])->distinct('case_id')->get()->count(),

        ),array ("Milling",array(
            $casesLogs->where('stage',2)->distinct('case_id')->whereBetween('created_at', [today()->subDay(7)->toDateString() . ' 00:00' ,today()->subDay(6)->toDateString() . ' 23:59'])->get()->count(),
            $casesLogs->where('stage',2)->distinct('case_id')->whereBetween('created_at', [today()->subDay(7)->toDateString() . ' 00:00' ,today()->subDay(5)->toDateString() . ' 23:59'])->get()->count(),
            $casesLogs->where('stage',2)->distinct('case_id')->whereBetween('created_at', [today()->subDay(7)->toDateString() . ' 00:00' ,today()->subDay(4)->toDateString() . ' 23:59'])->get()->count(),
            $casesLogs->where('stage',2)->distinct('case_id')->whereBetween('created_at', [today()->subDay(7)->toDateString() . ' 00:00' ,today()->subDay(3)->toDateString() . ' 23:59'])->get()->count(),
            $casesLogs->where('stage',2)->distinct('case_id')->whereBetween('created_at', [today()->subDay(7)->toDateString() . ' 00:00' ,today()->subDay(2)->toDateString() . ' 23:59'])->get()->count(),
            $casesLogs->where('stage',2)->distinct('case_id')->whereBetween('created_at', [today()->subDay(7)->toDateString() . ' 00:00' ,today()->subDay(1)->toDateString() . ' 23:59'])->get()->count(),
            $casesLogs->where('stage',2)->distinct('case_id')->whereBetween('created_at', [today()->subDay(7)->toDateString() . ' 00:00' ,today()->toDateString() . ' 23:59'])->get()->count(),

           )),array (
           $casesLogs->where('stage',3)->distinct('case_id')->whereBetween('created_at', [today()->subDay(7)->toDateString() . ' 00:00' ,today()->subDay(6)->toDateString() . ' 23:59'])->get()->count(),
           $casesLogs->where('stage',3)->distinct('case_id')->whereBetween('created_at', [today()->subDay(7)->toDateString() . ' 00:00' ,today()->subDay(5)->toDateString() . ' 23:59'])->get()->count(),
           $casesLogs->where('stage',3)->distinct('case_id')->whereBetween('created_at', [today()->subDay(7)->toDateString() . ' 00:00' ,today()->subDay(4)->toDateString() . ' 23:59'])->get()->count(),
           $casesLogs->where('stage',3)->distinct('case_id')->whereBetween('created_at', [today()->subDay(7)->toDateString() . ' 00:00' ,today()->subDay(3)->toDateString() . ' 23:59'])->get()->count(),
           $casesLogs->where('stage',3)->distinct('case_id')->whereBetween('created_at', [today()->subDay(7)->toDateString() . ' 00:00' ,today()->subDay(2)->toDateString() . ' 23:59'])->get()->count(),
           $casesLogs->where('stage',3)->distinct('case_id')->whereBetween('created_at', [today()->subDay(7)->toDateString() . ' 00:00' ,today()->subDay(1)->toDateString() . ' 23:59'])->get()->count(),
           $casesLogs->where('stage',3)->distinct('case_id')->whereBetween('created_at', [today()->subDay(7)->toDateString() . ' 00:00' ,today()->toDateString() . ' 23:59'])->get()->count(),

       ));

       return $ar;
    }
    public function assignToMe ($caseId ,$stage, $returnMessages = true ){

        $jobs =job::where("case_id",$caseId)->where("stage", $stage)->whereNull('assignee')->get();

        if (!$jobs)  return back()->with('error','Case has no jobs, add jobs first.');

        foreach($jobs as $job){
            if($stage == 6)
            $job->case->update(["finisher" => Auth()->user()->id ]) ;
            $job->assignee = Auth()->user()->id;
            $job->save();
        }

        $log = new caseLog(['user_id'=> Auth()->user()->id,'case_id'=>$caseId,'stage' =>$stage,'is_completion' =>0 ]);
        $log->save();
        if($returnMessages)
        return back()->with('success',"Case has been assigned to you!" );
    }
    public function assignAndFinish($caseId ,$stage ){
        $this->assignToMe($caseId ,$stage,false );
        $this->finishCaseStage($caseId ,$stage,false );
        return back()->with('success',"Case has been assigned to you and completed!" );
    }
    public function finishCaseStage ($caseId ,$stage,$returnMessages=true ){
        //$assignee is the employee currently working on the jobs
        $assignee = job::where("case_id",$caseId)->where("stage",$stage)->first();
        if(!$assignee) return back()->with('error',"Case Already Completed" );
        $assignee = job::where("case_id",$caseId)->where("stage",$stage)->first()->assignee;
        $jobs = job::where("case_id",$caseId)->where("stage",$stage)->where("assignee",$assignee)->get();
        $case = sCase::findOrFail($caseId);

        if (!$jobs) return back()->with('error','No Jobs found.');

        $nextStage=-3;
        foreach($jobs as $job){

            $nextStage = $this->getJobNextStage($job);

            // before QC ( 7 = QC ) just send them to next stage
            if($nextStage != 7 ){
                if($nextStage == 6 && isset($case->finisher))
                 $job->assignee = $case->finisher;
                 else
                $job->assignee = null;

                $job->stage = $nextStage;
                $job->save();
            }


            // If Next stage is QC check if all jobs are ready (in finishing) or not before sending them to QC
            else{
                  if ($this->allJobsAreIn($case,6) ){

                  $job->assignee = null;
                  $job->stage = $nextStage;
                  $job->save();
                }
                else
                return back()->with('error', 'Not all jobs are in finishing stage');
            }
        }


        // if next stage is Delivery, create invoice
        if($nextStage==8) $this->issueInvoice($job);

        // if all jobs are finished, apply invoice and set date delivered
        if($nextStage == -1){

            // if contains modification
            if($case->contains_modification == 1) {
                $log = failureLog::where("case_id", $case->id)->first();

                // if the failure log is found
                if($log){
                $case->actual_delivery_date =$log->old_delivery_date;
                    $note = new note();
                    $note->case_id = $case->id;
                    $note->note = "Modification Delivered On: " . now();
                    $note->written_by =  Auth()->user()->id;
                    $note->save();

                // if contains modification and the failure was not found
                }else{
                    $case->actual_delivery_date = now();
                    $note = new note();
                    $note->case_id = $case->id;
                    $note->note = "Failure Log was not found, no previous delivery date" ;
                    $note->written_by =  Auth()->user()->id;
                    $note->save();
                }
            }
            else{
            $case->actual_delivery_date = now();
            }
            $case->delivered_to_client = 1 ;
            $case->save();
            $this->applyInvoice($job);
        }


        $log = new caseLog(['user_id'=> $assignee,'case_id'=>$caseId,'stage' =>$stage,'is_completion' =>1 ]);
        $log->save();

        if ($returnMessages)
        return back()->with('success', "Case have been marked as finished.");
    }
    public function deliveredInBox ($caseId ){
        //$assignee is the employee currently working on the jobs
        $assignee = job::where("case_id",$caseId)->where("stage",8)->first();
        if(!$assignee) return back()->with('error',"Case Already Completed" );
        $assignee = job::where("case_id",$caseId)->where("stage",8)->first()->assignee;
        $jobs = job::where("case_id",$caseId)->where("stage",8)->where("assignee",$assignee)->get();
        $case = sCase::findOrFail($caseId);

        if (!$jobs) return back()->with('error','No Jobs found.');

        $nextStage=-3;
        foreach($jobs as $job){

            $nextStage = $this->getJobNextStage($job);

            // before QC ( 7 = QC ) just send them to next stage
            if($nextStage != 7 ){
                if($nextStage == 6 && isset($case->finisher))
                    $job->assignee = $case->finisher;
                else
                    $job->assignee = null;

                $job->stage = $nextStage;
                $job->save();
            }


            // If Next stage is QC check if all jobs are ready (in finishing) or not before sending them to QC
            else{
                if ($this->allJobsAreIn($case,6) ){

                    $job->assignee = null;
                    $job->stage = $nextStage;
                    $job->save();
                }
                else
                    return back()->with('error', 'Not all jobs are in finishing stage');
            }
        }


        // if next stage is Delivery, create invoice
        if($nextStage==8) $this->issueInvoice($job);

        // if all jobs are finished, apply invoice and set date delivered
        if($nextStage == -1){
            $case->delivered_in_box = 1;
            $this->createTag($case,15);
                // if contains modification
                if($case->contains_modification == 1) {
                    $log = failureLog::where("case_id", $case->id)->first();

                    // if the failure log is found
                    if($log){
                        $case->actual_delivery_date =now();
                        $note = new note();
                        $note->case_id = $case->id;
                        $note->note = "Modification Delivered On: " . now();
                        $note->written_by =  Auth()->user()->id;
                        $note->save();

                        // if contains modification and the failure was not found
                    }else{
                        $case->actual_delivery_date = now();
                        $note = new note();
                        $note->case_id = $case->id;
                        $note->note = "Failure Log was not found, no previous delivery date" ;
                        $note->written_by =  Auth()->user()->id;
                        $note->save();
                    }
                }
                else{
                    $case->actual_delivery_date = now();
                }
            $case->delivered_to_client = 1 ;
            $case->save();
            $this->applyInvoice($job);
        }


        $log = new caseLog(['user_id'=> $assignee,'case_id'=>$caseId,'stage' =>8,'is_completion' =>1 ]);
        $log->save();

            return back()->with('success', "Case have been marked as finished & delivered in box.");
    }


    public function getJobNextStage($job){
        $material = $job->material;
        $currentStage = $job->stage;

        /*
         * 1 => Design
         * 2 => Milling
         * 3 => 3D Printing
         * 4 => Sintering Furnace
         * 5 => Press Furnace
         * 6 => Finishing
         * 7 => Quality Control
         * 8 => Delivery
         * -1 => Finished
         */

        if ($material->design && $currentStage <1)  return 1;
        if ($material->mill && $currentStage <2 ) return 2;
        if ($material->print_3d && $currentStage <3) return 3;
        if ($material->sinter_furnace && $currentStage <4) return 4;
        if ($material->press_furnace && $currentStage <5) return 5;
        if ($material->finish && $currentStage <6) return 6;
        if ($material->qc&& $currentStage <7) return 7;
        if ($material->delivery && $currentStage <8)return 8;

        return -1;
        }

    public function issueInvoice($job){
        $case = sCase::findOrFail($job->case_id);
        /*invoice::where('case_id',$case->id)->delete();*/
        if($case->contains_modification) return;
        if($job->is_repeat){
            $invoice = new invoice();
            $invoice->status =0;
            $invoice->amount =0;
            $invoice->case_id =$case->id;
            $invoice->doctor_id =$case->client->id;
            $invoice->save();
            return;
        }


        $invoiceApplicable = true;
        $invoiceAmount = 0;
        foreach($case->jobs as $job) {
            if($job->is_repeat == 1 || $job->is_repeat == '1' || $job->is_modification == 1 || $job->is_modification == '1')
                continue;
            $jobPrice = (count(explode(',',$job->unit_num)) * $job->material->price) - $this->getDiscount($job,$case);
            $invoiceAmount += $jobPrice;
        }
        if ($invoiceApplicable){
            $invoice = new invoice();
            $invoice->status =0;
            $invoice->case_id =$case->id;
            $invoice->doctor_id =$case->client->id;
            if(isset($case->discount))
            {
                $invoice->amount_before_discount =$invoiceAmount;
                $invoice->amount =$invoiceAmount - $case->discount->discount;
            }
            else
            {
                $invoice->amount =$invoiceAmount;
                $invoice->amount_before_discount =$invoiceAmount;
            }
            $invoice->save();
        }
    }

    public function applyInvoice($job){
        $case = sCase::with('invoice')->where('id',$job->case_id)->get();
        if($case[0]->contains_modification) return;
        $allJobsCompleted = true;
        foreach($case[0]->jobs as $job)
            if($job->stage != -1)
             $allJobsCompleted = false;

        if ($allJobsCompleted)
        {
            $client = $case[0]->client;
            $invoice = $case[0]->invoice;
            $client->balance =  $client->balance + $invoice->amount ?? 0;
            $invoice->status = 1;
            $invoice->date_applied = now();
            $invoice->save();
            $client->save();
            $patientName=$case[0]->patient_name;
            if($case[0]->delivered_in_box) {
                $this->sendNotification($client->doc_notification_token, "Case has been delivered in box", "Case of $patientName has been delivered In-Box",   "openCompletedCases");
                $this->sendNotification($client->clinic_notification_token, "Case has been delivered in box" ,"Case of $patientName has been delivered In-Box","openCompletedCases");
            }
            else
            {
                $this->sendNotification($client->doc_notification_token, "Case has been delivered", "Case of $patientName has been delivered", "openCompletedCases");
                $this->sendNotification($client->clinic_notification_token, "Case has been delivered", "Case of $patientName has been delivered", "openCompletedCases");
            }
            }
    }

    public function invoicesList(Request $request)
    {
        if ($request->from && $request->to) {
            $from = $request->from;
            $to = $request->to;
        } else {
            $from = date('Y-m-d', strtotime('first day of this month'));
            $to = now()->toDateString();
        }
        $invoices = invoice::whereBetween('date_applied', [$from . ' 00:00', $to . ' 23:59']);


        if ($request->doctor && !in_array("all", $request->doctor))
            $invoices = $invoices->whereIn('doctor_id', $request->doctor);


        if ($request->patient_name) {
        $invoices = $invoices->whereHas('case', function ($q) use ($request) {
            $q->where('patient_name', 'like', '%' . $request->patient_name . '%');
        });
        }

        //dd($this->getQuery($invoices));
          $invoices=$invoices->get();


        $selectedClients = $request->doctor;
        $clients = client::all();

        return view('generic.invoices-list',compact('invoices','clients','to','from','selectedClients','clients'))->with('patientName',$request->patient_name);
    }

    public function getDiscount($job,$case){
        $discounts = $case->client->discounts;
        $discountOfMaterial = $discounts->where('material_id', $job->material_id)->first();
        // No Discount
        if(!$discountOfMaterial) return 0;

        //Fixed Discount
        if ($discountOfMaterial && $discountOfMaterial->type === 0) {
            return count(explode(',',$job->unit_num)) *$discountOfMaterial->discount;

        // Percentage Discount
        } else if ($discountOfMaterial->type) {
           return  (count(explode(',',$job->unit_num))) * ($job->material->price * ($discountOfMaterial->discount / 100));
        }
    }

    public function allJobsAreIn($case,$stage){
        foreach ($case->jobs->where('stage','!=',-1) as $job)
            if($job->stage < $stage)
                return false;
        return true;
    }

    public function assignToDelivery(Request $request){
        $case = sCase::where('id',$request->case_id)->first();

        if(!$case) back()->with('error', "Case not found");
        if(!$this->allJobsAreIn($case,8)) return back()->with('error', "Not all Jobs are ready to deliver");
        if(!$case->jobs) return back()->with('error', "Case has no jobs or jobs not found.");

        foreach ($case->jobs as $job){
            $job->assignee = $request->driver_user;
            $job->stage = 8;
            $job->delivery_accepted =null;
            $job->save();
        }

        $DeliLog = new caseLog(['user_id'=> $request->driver_user,'case_id'=>$request->case_id,'stage' =>8,'is_completion' =>0]);
        $DeliLog->save();

        return back()->with('success', "Case has been assigned to ". User::where('id',$request->driver_user)->first()->first_name . " and is pending his/her acceptance" );

    }

    public function acceptCaseByDelivery($id){

        foreach (job::where("case_id",$id)->get() as $job){
            $job->assignee = Auth()->user()->id;
            $job->delivery_accepted = Auth()->user()->id;
            $job->save();
        }



        // is_completion = 3 means accepting by delivery person ( to save creating an extra column)
        $DeliLog = new caseLog(['user_id'=> Auth()->user()->id,'case_id'=>$id,'stage' =>8,'is_completion' =>3         ]);
        $DeliLog->save();
        return back()->with('success', "Case has been assigned to you!" );
    }
    public function viewVoucher($id){
        $case = sCase::where('id',$id)->first();
        return view('delivery.view-voucher', compact('case'));
    }
    public function externallyMilled (Request $request)
    {
        $jobs = job::where("case_id", $request->case_id)->where("stage", 2)->where("assignee", Auth()->user()->id)->get();

        if (!$jobs) return back()->with('error', 'No Jobs found.');

        foreach ($jobs as $job) {
            $nextStage = $this->getJobNextStage($job);
            $job->milling_lab = $request->lab_id;
            $job->assignee = null;
            $job->stage = $nextStage;
            $job->save();
        }

        $log = new caseLog(['user_id'=> Auth()->user()->id,'case_id'=>$request->case_id,'stage' =>2,'is_completion' =>1 ]);
        $log->save();
        return back()->with('success', "Case have been marked as finished." );
    }
    public function deliverySchedule(Request $request){

        if ($request->from && $request->to){
            $data['from'] = $request->from;
            $data['to'] = $request->to;
            $cases = sCase::with('client')->whereBetween(
                'initial_delivery_date', array($data['from'], $data['to']))
                ->where('delivered_to_client', '=', 0)
                ->orderBy('cases.initial_delivery_date', 'ASC')->get();

        }else {
            $data['from'] = today()->subDays(356)->toDateString() . ' 00:00';
            $data['to'] = today()->addDays(1)->toDateString() . ' 23:59';
            $cases = sCase::with('client')->whereBetween(
                'initial_delivery_date', array( $data['from'] , $data['to']))
                ->where('delivered_to_client', '=', 0)
                ->orderBy('cases.initial_delivery_date', 'ASC')->get();
        }


        return view('delivery.delivery-schedule',compact('cases','data'));
    }
    public function updateDeliveryDate(Request $request){
        $action = "";
        $transaction = DB::transaction(function () use ($request) {
            $case = sCase::where('id', $request->id)->first();
            if (!$case) {
                return false;
            }
            $action = "Updated delivery date from [" . str_replace('T', " ",$case->initial_delivery_date) . "] to  [". $request->delivery_date .']';
            $case->initial_delivery_date = $request->delivery_date;
            $case->save();
            $editLogRecord = new editLog();
            $editLogRecord->case_id = $request->id;
            $editLogRecord->user_id = Auth()->user()->id;
            $editLogRecord->action = $action;
            $editLogRecord->save();
            $note = new note();
            $note->case_id = $request->id;
            $note->note = $action;
            $note->written_by =  Auth()->user()->id;
            $note->save();
            return true;
        });
        if ($transaction) {
            return back()->with('success', 'Case delivery date has been updated');
        } else {
            return back()->with('error', 'Something went wrong');
        }

    }
    public function viewSingleScreen(){
        $cases = sCase::whereNull('actual_delivery_date')->get();
        return view('generic.screen', compact('cases'));
    }
    public function deleteCase($id){
        $case = sCase::where('id',$id)->first();
        DB::beginTransaction();
        $case->jobs()->delete();
        $case->notes()->delete();
        $case->photos()->delete();
        $case->tags()->delete();
        $case->discount()->delete();
        $case->invoice()->delete();
        $case->delete();
        caseLog::where('case_id',$id)->delete();

        DB::commit();

        return back()->with('success', 'Case and all its information deleted successfully.');
    }
    public function detectNewJobStage(Request $request){
        $dummyJob = new job();
        $dummyJob->type = $request->jobType;
        $dummyJob->case_id = $request->case_id;
        $dummyJob->material_id = $request->materialId;
        $dummyJob->save();
        $stage = $this->lowestJobStageApplicable($dummyJob,$request->case_id);
        $case = sCase::findOrFail($request->case_id);
        job::where('id', $dummyJob->id)->forceDelete();

        if ($this->isCaseFinished($request->case_id))
            return response()->json(array('msg'=> "Completed"),200);


        else if($this->caseHasNoJobs($request->case_id))
            return response()->json(array('msg'=> "Design"),200);
        else if (!$case->hasModels() && $request->jobType ==4)
            return response()->json(array('msg'=> $this->stageToText(1)),200);
        else
            return response()->json(array('msg'=> $this->stageToText($stage)),200);

    }
    public function viewInvoice($caseId){
        $case = sCase::findOrFail($caseId);
        return view('generic.invoice-view', compact('case'));
    }
    public function deletedCases(){
        $cases = sCase::onlyTrashed()->paginate(10);
        $trashedCases = true;
        return view('cases.index', compact('cases','trashedCases'));

    }
    public function lockCase($caseId){
        $case = sCase::findOrFail($caseId);
        $case->update(['locked'=>1]);
        return back()->with('success', 'Case locked successfully.');

    }
    public function unlockCase($caseId){
        $case = sCase::findOrFail($caseId);
        $case->update(['locked'=>0]);
        $this->createTag($case,14);

        return back()->with('success', 'Case un-locked successfully.');

    }
    public function restoreDeletedCase ($id){
        $case = sCase::withTrashed()->where('id',$id)->first();
        DB::beginTransaction();
        $case->jobs()->withTrashed()->restore();
        $case->notes()->withTrashed()->restore();
        $case->photos()->withTrashed()->restore();
        $case->tags()->withTrashed()->restore();
        $case->discount()->withTrashed()->restore();
        $case->invoice()->withTrashed()->restore();
        $case->restore();
        caseLog::where('case_id',$id)->withTrashed()->restore();;

        DB::commit();
        return back()->with('success', 'Case restored successfully.');
    }
    public function globalSearch(Request $request)
    {
        $cases = sCase::query();

        $searchText = $request->searchText;

            // split on 1+ whitespace & ignore empty (eg. trailing space)
            $searchValues = preg_split('/\s+/', $searchText, -1, PREG_SPLIT_NO_EMPTY);
            $cases = $cases->where(function ($q) use ($searchValues) {
                foreach ($searchValues as $value) {
                    $q->orWhere('patient_name', 'like', "%{$value}%");
                }
            });

        $cases = $cases->orderByRaw('-`actual_delivery_date` ASC')->orderBy("initial_delivery_date",'asc')->paginate(20)->withQueryString();


        $isSearchResults = true;
        return view ('cases.index',compact('cases','isSearchResults'));
    }
    public function rejectedCases(Request $request)
    {
        if ($request->from && $request->to) {
            $from = $request->from ;
            $to = $request->to ;
        }
        else {
            $from = date('Y-m-d', strtotime('-30 days'));
            $to = now()->toDateString();
        }

        if ($request->doctor && !in_array( "all",$request->doctor))
            $cases = sCase::whereHas('jobs', function ($q) {
                $q->where('is_rejection',1);
            })->whereBetween('created_at', [ $from. ' 00:00', $to . ' 23:59'])->whereIn('doctor_id',$request->doctor);

        else
        $cases = sCase::whereHas('jobs', function ($q) {
            $q->where('is_rejection',1);
        })->whereBetween('created_at', [ $from. ' 00:00', $to . ' 23:59']);

        if ($request->patient_name)
            $cases= $cases->where('patient_name', 'like', '%' . $request->patient_name . '%')->get();
        else
            $cases= $cases->get();

        $selectedClients = $request->doctor;
        $clients = client::all();
        return view ('cases.rejected-cases',compact('cases','from','to','selectedClients','clients'))->with('patientName',$request->patient_name);
    }
    public function resetCaseToWaiting($id,$stage){
        $caseJobs = job::where('case_id',$id)->where("stage",$stage)->get();

        if(!$caseJobs)
            return back()->with('error', 'Case jobs not found.');

        foreach($caseJobs as $job){
            $job->assignee = null;
            $job->delivery_accepted = null;
            $job->save();
        }

        return back()->with('success', 'Case has been reset successfully.');
    }
    public function completeByAdmin($id,$stage){
        $this->finishCaseStage($id,$stage,false);
        return back()->with('success', 'Case has been overridden & completed successfully.');
    }

    public function sendNotification ($token,$title,$body,$clickAction)
    {
// FCM endpoint URL
        $fcmsendUrl = 'https://fcm.googleapis.com/v1/projects/sigma-f8312/messages:send';

// Create the notification message
        $notificationMessage = [
            "message" => [
                "token" => $token,
               "notification" => [
                    "title" => $title,
                    "body" => $body,

                ],
                "data" =>[
                    "click_action" => $clickAction,
                    "title" => $title,
                    "body" => $body,
                ],
                "android"=> [
                    "direct_boot_ok"=> true,
                     "notification"=> [
                     "default_sound" =>false,
                     "sound"=> "alert.mp3",
                     "channel_id"=> "noti_push_app_1",
                     "image"=> 'http://161.35.46.18/logo_small.png'
                         ]
                     ],
                "apns"=> [
                "headers"=> [
                    "apns-priority"=> "10"
                  ],
                "payload" => [
                    "aps"=> [
                        "sound"=> "alert.mp3",
                    ],
                ],
                    "fcm_options"=> [
                        "image"=> "http://161.35.46.18/logo_small.png"
              ]
            ],
            ]
        ];

// Convert the message to JSON
        $jsonMessage = json_encode($notificationMessage);

// Set up the headers with the service account credentials
        $headers = [
            'Authorization: Bearer ' . $this->generateAccessToken(),
            'Content-Type: application/json; charset=utf-8',
        ];

// Initialize cURL session
        $ch = curl_init($fcmsendUrl);

// Set cURL options
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonMessage);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
// Execute cURL session
        $response = curl_exec($ch);


        if (curl_errno($ch)) {
            echo 'cURL Error: ' . curl_error($ch);
        } else {
            // Check the HTTP status code
            $httpStatus = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            if ($httpStatus == 200) {
                echo "Notification sent successfully.\n";
                echo $response;
            } else {
                echo "Failed to send notification.\n";
                echo "HTTP Status Code: " . $httpStatus . "\n";
                echo "Response: " . $response;
            }
        }


        curl_close($ch);
    }
    public function generateAccessToken(){
        $accessTokenLink = 'https://oauth2.googleapis.com/token';

// Create the notification message
        $message = [
            "grant_type" => "urn:ietf:params:oauth:grant-type:jwt-bearer",
            "assertion" => $this->generateJWT()
        ];

// Convert the message to JSON
        //$jsonMessage = json_encode($message,true);

// Set up the headers with the service account credentials
        $headers = [
            'Content-Type: application/x-www-form-urlencoded',
        ];

// Initialize cURL session
        $ch = curl_init($accessTokenLink);

// Set cURL options
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($message));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
// Execute cURL session
        $response = curl_exec($ch);
        $json =json_decode($response,true);
        return $json["access_token"] ;
    }
    public function generateJWT(){

        $googleConfig = [
            'iss' => 'sigmalab@sigma-f8312.iam.gserviceaccount.com',
            'private_key' => "-----BEGIN PRIVATE KEY-----\nMIIEvQIBADANBgkqhkiG9w0BAQEFAASCBKcwggSjAgEAAoIBAQDVMjAPM6z/N0Ni\njHx1cdAMQN2nNjCLnRx5CZIy2mhT709U75EAEmrWrQjtlIVTsOfwBudim+YqDjLw\nrnxTHDjwBNsAogxVmu8fj5Di1z3mjfMlWajeyYGXaT0SVcblM53Lc5MhJxtCJk28\nWcGHmgVT1o0hewNuFf9qgDZyf2vbXbSsmYQVz1Rc/v0PIHd8rHreH5W5AmyTcZhh\nZSk5+MYxl1uEUlAnKZ16csjrT5AV8IyassK3Ru1QSP7loAmxi501QVxwZ9OvBJS8\nadcAL9H3YwFicg9eyetSleOiyfbTw6jH91PZS21jaUkD0oKGEFNQnvJywB81uvcH\nO9FZ7SWJAgMBAAECggEAL5qMu6A8xSHoVHVtBuZaX5oORBtn/Iygwm/+Koe1GuTJ\nEHyLonn6TCQH5dCvcpACQgiwmsaXvpU8D5zOWtpm5kUXR41ndqfpM+FhJx2Lj1Lr\n00+xUsmou4++mLz5c80yMy8Dz7fFMOCPo/pgqbAc92rlSXAHxIl55iRpw+gqw6jA\n6YB0P9vGFe8dGTQmamnGNu5jtRDWaNeGOYmBGON0gXsp+I2dGjNmMOwDYOWDR+CF\nKSqyikS+LFrvXXvmqVfBPAqV0bWCCytkAEE4ddGtyhW03VMaNS7UlMaNWTVkSsxb\nEA57dcRZmFsEmz9updR23OfripMmmmas2p0TGgmbuQKBgQDt+yFpmcvYttQm1QD/\nG065hwbcvoBwV+eBHV0lSRnRLeQ4OIC9WfLW/CI4Foe68OygVhh5DSGmdBvZIraJ\n2ooYTmOSxULGJZ8D/wUnLWjOymljG9EKjiLOt8+Eiv3LVginjb6B9QSNCQ8vxwD5\nS01yPu/hfARuoh9JWRT5MBrbFQKBgQDlVqRga58IZy0jAMyUwTIUN
wcuq8HbUHRs\nWyMTkKTIRAFPpg99uXaNUSrniJZAToGOYfFaMDuk3yYBjMxViyllRqrP+FKwyeGT\n//sSNaJXxccEd5h2sBzyicSuXOmcydPHZLkc1QQ+ZczDrZE9AM0i1ycBvDrBTNA3\nr6zLAX5tpQKBgQCGJxsevGP9NpNBkLGPHYWzcDqeFYWxztviHPt1GVBEaupMBw4L\nr7kFF/zyQUEiUM4TVHVXR9/ARZOtQ7RC4b8XFJltE2Yg7PRG/GubOi3q5I+kHvoo\nSRe2EEgbH38SMN2QFodeGxEFsCWveS9DWP+/d1sicRbOhvW8E0uPbV62QQKBgC2M\nP6lGtpccpsJE7ly84g1RwINsaVv9ZqH+l8DTAWck2n3PJVR6+Sin7jV90xmCfgih\nOyYGXlIoX4v/QrXapaYPmu0jDIlADyUtuder/0ofZZ9lgUpRP+6LnhxjJ6KUExOO\n1ZT8WZNq9HgIiMfs2NEKmhymHaU2dEQbB95ptYphAoGAIyt1PWeDS0itBpdiU/Ex\nlFBJJThpFpgPeniEeLPHYwxmSyxZA+YGlaDL3FUKFFzXd6dXzVSXEYWCzCxXdCaD\nlIWsg9FEDR10izL7tWFMRrh4xI+LerkRwDh9tvCdA9qCasuhYKhlrXqNZdfEth5p\nObe4WbY0++PGApnSltuiTNc=\n-----END PRIVATE KEY-----\n\\",
            'aud' => 'https://www.googleapis.com/oauth2/v4/token',
            'exp' => time() + 3600,
            "scope" => "https://www.googleapis.com/auth/firebase.messaging",// Expiration time (1 hour from now)
            "iat"=>  time()
        ];

// Create the JWT
        $jwt = JWT::encode($googleConfig, $googleConfig['private_key'], 'RS256');

        return $jwt;

    }
    public function testNotification()
    {
        $client = client::where("id",7)->first();
        $tokenType = 1;
        $patient_name = "يزن شريتح";
        // 1=> inbox  2=> case delivered  3=> new payment
        switch ($tokenType) {
            case 0:
                if($client->doc_notification_token)
            $this->sendNotification($client->doc_notification_token, "Case Delivered In-Box",
                "Case of $patient_name has been delivered in box ",
                "openCompletedCases");
            if($client->clinic_notification_token)
            $this->sendNotification($client->clinic_notification_token, "Case Delivered In-Box",
                 "Case of $patient_name has been delivered in box " ,
                "openCompletedCases");
            break;
            case 1:
                if($client->doc_notification_token)
            $this->sendNotification($client->doc_notification_token,
                "Case Delivered", "Case of $patient_name has been delivered",
                "openCompletedCases");
                if($client->clinic_notification_token)
            $this->sendNotification($client->clinic_notification_token,
                "Case Delivered", "Case of $patient_name has been delivered",
                "openCompletedCases");
            break;
            case 2:
                if($client->doc_notification_token)
                $this->sendNotification($client->doc_notification_token,
                    "Payment Received",
                    "100 " . "JOD has been received",
                    "OpenAccountStatement",
                    123);
                break;
        }
        }
}