<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlogsRequest;
use App\Models\BlogsModel;
use App\Traits\CommonFunctions;
use Exception;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class BlogController extends Controller
{
    use CommonFunctions;
    //

    public function blogs()
    {
        return view("Dashboard.Pages.manageBlogs");
    }

    public function blogsData()
    {

        $query = BlogsModel::select(
            BlogsModel::IMAGE,
            BlogsModel::ID,
            BlogsModel::TITLE,
            BlogsModel::SHORT_DESCRIPTION,
            BlogsModel::DESCRIPTION,
            BlogsModel::META_TITLE,
            BlogsModel::META_KEYWORD,
            BlogsModel::META_DESCRIPTION,

            BlogsModel::DATE,

            BlogsModel::SLIDE_SORTING,
            BlogsModel::SLIDE_STATUS
        );
        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $btn_edit = '<a data-row="' . base64_encode(json_encode($row)) . '" href="javascript:void(0)" class="edit btn btn-primary btn-sm">Edit</a>';

                $btn_disable = ' <a   href="javascript:void(0)" onclick="Disable(' . $row->{BlogsModel::ID} . ')" class="btn btn-danger btn-sm">Disable Slide</a>';
                $btn_enable = ' <a   href="javascript:void(0)" onclick="Enable(' . $row->{BlogsModel::ID} . ')" class="btn btn-primary btn-sm">Enable Slide</a>';
                if ($row->{BlogsModel::SLIDE_STATUS} == BlogsModel::SLIDE_STATUS_DISABLED) {
                    return $btn_edit . $btn_enable;
                } else {
                    return $btn_edit . $btn_disable;
                }
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function saveBlogs(BlogsRequest $request)
    {
        try {
            switch ($request->input("action")) {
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
                    $return = ["status" => false, "message" => "Unknown case", "data" => ""];
            }
        } catch (Exception $exception) {
            $return = $this->reportException($exception);
        }
        return response()->json($return);
    }

    public function insertSlide(BlogsRequest $request)
    {
        $imageUpload = $this->slideImageUpload($request);
        if ($imageUpload["status"]) {
            $BlogsModel = new BlogsModel();
            $BlogsModel->{BlogsModel::IMAGE} = $imageUpload["data"]["image"];

            $BlogsModel->{BlogsModel::TITLE} = $request->input(BlogsModel::TITLE);
            $BlogsModel->{BlogsModel::DESCRIPTION} = $request->input(BlogsModel::DESCRIPTION);
            $BlogsModel->{BlogsModel::SHORT_DESCRIPTION} = $request->input(BlogsModel::SHORT_DESCRIPTION);
            $BlogsModel->{BlogsModel::META_TITLE} = $request->input(BlogsModel::META_TITLE);
            $BlogsModel->{BlogsModel::META_KEYWORD} = $request->input(BlogsModel::META_KEYWORD);
            $BlogsModel->{BlogsModel::META_DESCRIPTION} = $request->input(BlogsModel::META_DESCRIPTION);
            $BlogsModel->{BlogsModel::DATE} = $request->input(BlogsModel::DATE);
            $BlogsModel->{BlogsModel::SLIDE_STATUS} = $request->input(BlogsModel::SLIDE_STATUS);
            $BlogsModel->{BlogsModel::SLIDE_SORTING} = $request->input(BlogsModel::SLIDE_SORTING);
            $BlogsModel->{BlogsModel::STATUS} = 1;
            $BlogsModel->{BlogsModel::CREATED_BY} = Auth::user()->id;
            $BlogsModel->save();
            $return = ["status" => true, "message" => "Saved successfully", "data" => null];
            $this->forgetSlides();
        } else {
            $return = $imageUpload;
        }
        return $return;
    }

    public function slideImageUpload(BlogsRequest $request)
    {
        $uploads = [];

        if ($request->hasFile('image')) {
            $imageId = BlogsModel::max(BlogsModel::ID) + 1 . "_" . strtotime($this->timeNow());
            $upload = $this->uploadLocalFile($request, "image", "/website/uploads/Slider/", "slide_$imageId");
            if ($upload["status"]) {
                $uploads['image'] = $upload["data"];
            } else {
                return $upload; // return early if there's an error
            }
        }

       

        return ["status" => true, "data" => $uploads];
    }


    public function updateSlide(BlogsRequest $request)
    {
        $check = BlogsModel::where([BlogsModel::ID => $request->input(BlogsModel::ID), BlogsModel::STATUS => 1])->first();
        if ($check) {
            if ($request->hasFile('image') || $request->hasFile('author_image')) {
                $imageUpload = $this->slideImageUpload($request);
                if ($imageUpload["status"]) {
                    if (!empty($imageUpload["data"]["image"])) {
                        $check->{BlogsModel::IMAGE} = $imageUpload["data"]["image"];
                    }


                    // update other fields
                    $check->{BlogsModel::TITLE} = $request->input(BlogsModel::TITLE);

                    $check->{BlogsModel::SLIDE_SORTING} = $request->input(BlogsModel::SLIDE_SORTING);
                    $check->{BlogsModel::DESCRIPTION} = $request->input(BlogsModel::DESCRIPTION);
                    $check->{BlogsModel::SHORT_DESCRIPTION} = $request->input(BlogsModel::SHORT_DESCRIPTION);
                    $check->{BlogsModel::META_TITLE} = $request->input(BlogsModel::META_TITLE);
                    $check->{BlogsModel::META_KEYWORD} = $request->input(BlogsModel::META_KEYWORD);
                    $check->{BlogsModel::META_DESCRIPTION} = $request->input(BlogsModel::META_DESCRIPTION);
                    $check->{BlogsModel::DATE} = $request->input(BlogsModel::DATE);
                    $check->{BlogsModel::SLIDE_STATUS} = $request->input(BlogsModel::SLIDE_STATUS);
                    $check->{BlogsModel::UPDATED_BY} = Auth::user()->id;
                    $check->save();

                    $this->forgetSlides();
                    $return = ["status" => true, "message" => "Updated successfully", "data" => null];
                } else {
                    $return = $imageUpload;
                }
            }

            else {
                $check->{BlogsModel::TITLE} = $request->input(BlogsModel::TITLE);
                $check->{BlogsModel::DESCRIPTION} = $request->input(BlogsModel::DESCRIPTION);
                $check->{BlogsModel::SHORT_DESCRIPTION} = $request->input(BlogsModel::SHORT_DESCRIPTION);
                $check->{BlogsModel::META_TITLE} = $request->input(BlogsModel::META_TITLE);
                $check->{BlogsModel::META_KEYWORD} = $request->input(BlogsModel::META_KEYWORD);
                $check->{BlogsModel::META_DESCRIPTION} = $request->input(BlogsModel::META_DESCRIPTION);
                $check->{BlogsModel::DATE} = $request->input(BlogsModel::DATE);
                $check->{BlogsModel::DATE} = $request->input(BlogsModel::DATE);
                $check->{BlogsModel::SLIDE_STATUS} = $request->input(BlogsModel::SLIDE_STATUS);
                $check->{BlogsModel::UPDATED_BY} = Auth::user()->id;
                $check->save();
                $this->forgetSlides();
                $return = ["status" => true, "message" => "Updated successfully", "data" => null];
            }
        }
        else {
            $return = ["status" => false, "message" => "Details not found.", "data" => null];
        }
        return $return;
    }


    public function enableDisableSlide(BlogsRequest $request)
    {
        $check = BlogsModel::find($request->input(BlogsModel::ID));
        if ($check) {
            $check->{BlogsModel::UPDATED_BY} = Auth::user()->id;
            if ($request->input("action") == "enable") {
                $check->{BlogsModel::SLIDE_STATUS} = BlogsModel::SLIDE_STATUS_LIVE;
                $return = ["status" => true, "message" => "Enabled successfully.", "data" => ""];
            } else {
                $check->{BlogsModel::SLIDE_STATUS} = BlogsModel::SLIDE_STATUS_DISABLED;
                $return = ["status" => true, "message" => "Disabled successfully.", "data" => ""];
            }
            $this->forgetSlides();
            $check->save();
        } else {
            $return = ["status" => false, "message" => "Details not found.", "data" => ""];
        }
        return $return;
    }
}
