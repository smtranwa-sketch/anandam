<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServicesRequest;
use App\Models\ServicesModel;
use App\Traits\CommonFunctions;
use Exception;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class ServicesController extends Controller
{
    use CommonFunctions;
    //

    public function services(){
        return view("Dashboard.Pages.services");
    }

    public function servicesData(){

        $query = ServicesModel::select(
        ServicesModel::ID,
        ServicesModel::IMAGE,
        ServicesModel::TITLE,
        ServicesModel::SHORT_DESCRIPTION,
        ServicesModel::DESCRIPTION,
        ServicesModel::META_TITLE,
        ServicesModel::META_KEYWORD,
        ServicesModel::META_DESCRIPTION,
        ServicesModel::SLIDE_SORTING,
        ServicesModel::SLIDE_STATUS);
        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('action', function ($row){
                $btn_edit = '<a data-row="' . base64_encode(json_encode($row)) . '" href="javascript:void(0)" class="edit btn btn-primary btn-sm">Edit</a>';

                $btn_disable = ' <a   href="javascript:void(0)" onclick="Disable('.$row->{ServicesModel::ID}.')" class="btn btn-danger btn-sm">Disable Slide</a>';
                $btn_enable = ' <a   href="javascript:void(0)" onclick="Enable('.$row->{ServicesModel::ID}.')" class="btn btn-primary btn-sm">Enable Slide</a>';
                if($row->{ServicesModel::SLIDE_STATUS}==ServicesModel::SLIDE_STATUS_DISABLED){
                    return $btn_edit.$btn_enable;
                }else{
                    return $btn_edit.$btn_disable;
                }
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function saveServices(ServicesRequest $request){
        try{
            switch($request->input("action")){
                case "insert":
                    $return = $this->insertSlide($request);
                    break;
                case "update":
                    $return = $this->updateSlide($request);
                    break;
                case "enable":
                case "disable":
                    $return = $this->enableDisableSlide($request);
                    break;
                default:
                $return = ["status"=>false,"message"=>"Unknown case","data"=>""];
            }
        }catch(Exception $exception){
            $return = $this->reportException($exception);
        }
        return response()->json($return);
    }

   public function insertSlide(ServicesRequest $request)
{
    $imageUpload = $this->slideImageUpload($request);
        if($imageUpload["status"]){
            $sliderModel = new ServicesModel();
            $sliderModel->{ServicesModel::IMAGE} = $imageUpload["data"];
            $sliderModel->{ServicesModel::TITLE} = $request->input(ServicesModel::TITLE);
            $sliderModel->{ServicesModel::DESCRIPTION} = $request->input(ServicesModel::DESCRIPTION);
            $sliderModel->{ServicesModel::SHORT_DESCRIPTION} = $request->input(ServicesModel::SHORT_DESCRIPTION);
            $sliderModel->{ServicesModel::META_TITLE} = $request->input(ServicesModel::META_TITLE);
            $sliderModel->{ServicesModel::META_KEYWORD} = $request->input(ServicesModel::META_KEYWORD);
            $sliderModel->{ServicesModel::META_DESCRIPTION} = $request->input(ServicesModel::META_DESCRIPTION);
            $sliderModel->{ServicesModel::SLIDE_STATUS} = $request->input(ServicesModel::SLIDE_STATUS);
            $sliderModel->{ServicesModel::SLIDE_SORTING} = $request->input(ServicesModel::SLIDE_SORTING);
            $sliderModel->{ServicesModel::STATUS} = 1;
            $sliderModel->{ServicesModel::CREATED_BY} = Auth::user()->id;
            $sliderModel->save();
            $return = ["status"=>true,"message"=>"Saved successfully","data"=>null];
            $this->forgetSlides();
        }else{
            $return = $imageUpload;
        }
        return $return;
}


    public function slideImageUpload(ServicesRequest $request){
        $maxId = ServicesModel::max(ServicesModel::ID);
        $maxId += 1;
        $timeNow = strtotime($this->timeNow());
        $maxId .= "_$timeNow";
        return $this->uploadLocalFile($request,"image","/website/uploads/Slider/","slide_$maxId");
    }

  public function updateSlide(ServicesRequest $request){
        $check = ServicesModel::where([ServicesModel::ID=>$request->input(ServicesModel::ID),ServicesModel::STATUS=>1])->first();
        if($check){
            if($request->input(ServicesModel::IMAGE)){
                $imageUpload =$this->slideImageUpload($request);
                if($imageUpload["status"]){
                    $check->{ServicesModel::IMAGE} = $imageUpload["data"];
                    $check->{ServicesModel::SLIDE_SORTING} = $request->input(ServicesModel::SLIDE_SORTING);
                    $check->{ServicesModel::TITLE} = $request->input(ServicesModel::TITLE);
                    $check->{ServicesModel::SHORT_DESCRIPTION} = $request->input(ServicesModel::SHORT_DESCRIPTION);
                    $check->{ServicesModel::META_TITLE} = $request->input(ServicesModel::META_TITLE);
                    $check->{ServicesModel::META_KEYWORD} = $request->input(ServicesModel::META_KEYWORD);
                    $check->{ServicesModel::META_DESCRIPTION} = $request->input(ServicesModel::META_DESCRIPTION);
                    $check->{ServicesModel::SLIDE_STATUS} = $request->input(ServicesModel::SLIDE_STATUS);
                    $check->{ServicesModel::UPDATED_BY} = Auth::user()->id;
                    $check->save();
                    $this->forgetSlides();
                    $return = ["status"=>true,"message"=>"Updated successfully","data"=>null];
                }else{
                    $return = $imageUpload;
                }
            }else{
                $check->{ServicesModel::SLIDE_SORTING} = $request->input(ServicesModel::SLIDE_SORTING);
                $check->{ServicesModel::TITLE} = $request->input(ServicesModel::TITLE);
                $check->{ServicesModel::DESCRIPTION} = $request->input(ServicesModel::DESCRIPTION);
                $check->{ServicesModel::SHORT_DESCRIPTION} = $request->input(ServicesModel::SHORT_DESCRIPTION);
                $check->{ServicesModel::META_TITLE} = $request->input(ServicesModel::META_TITLE);
                $check->{ServicesModel::META_KEYWORD} = $request->input(ServicesModel::META_KEYWORD);
                $check->{ServicesModel::META_DESCRIPTION} = $request->input(ServicesModel::META_DESCRIPTION);
                $check->{ServicesModel::SLIDE_STATUS} = $request->input(ServicesModel::SLIDE_STATUS);
                $check->{ServicesModel::UPDATED_BY} = Auth::user()->id;
                $check->save();
                $this->forgetSlides();
                $return = ["status"=>true,"message"=>"Updated successfully","data"=>null];
            }
        }else{
            $return = ["status"=>false,"message"=>"Details not found.","data"=>null];
        }
        return $return;
    }

    public function enableDisableSlide(ServicesRequest $request){
        $check = ServicesModel::find($request->input(ServicesModel::ID));
        if($check){
            $check->{ServicesModel::UPDATED_BY} = Auth::user()->id;
            if($request->input("action")=="enable"){
                $check->{ServicesModel::SLIDE_STATUS} = ServicesModel::SLIDE_STATUS_LIVE;
                $return = ["status"=>true,"message"=>"Enabled successfully.","data"=>""];
            }else{
                $check->{ServicesModel::SLIDE_STATUS} = ServicesModel::SLIDE_STATUS_DISABLED;
                $return = ["status"=>true,"message"=>"Disabled successfully.","data"=>""];
            }
            $this->forgetSlides();
            $check->save();
        }else{
            $return = ["status"=>false,"message"=>"Details not found.","data"=>""];
        }
        return $return;
    }
}
