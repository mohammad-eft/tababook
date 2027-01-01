<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\writer;
use Illuminate\Support\Facades\Storage;

class WriterController extends Controller
{

    // hepler methods

    public function uploadImage(Request $request)
    {
        $validated = $request->validate([
            'files' => ['required', 'array'],
            'files.*' => ['required', 'image', 'max:2048'],
        ]);

        $uploadedFiles = [];

        foreach ($validated['files'] as $file) {
            $path = $file->store('writers', 'public');

            if (!$path) {
                throw new \RuntimeException('ذخیره تصویر با خطا مواجه شد.');
            }

            $uploadedFiles[] = [
                'name' => $file->getClientOriginalName(),
                'url' => asset('storage/' . $path),
                'path' => $path,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => [
                'files' => $uploadedFiles,
            ],
        ]);
    }

    public function deleteImage(Request $request)
    {
        $request->validate([
            'path' => ['required', 'string'],
        ]);

        $path = $request->path;

        // فقط تصاویر پوشه writers اجازه حذف دارند
        if (!str_starts_with($path, 'writers/')) {
            return response()->json([
                'success' => false,
                'message' => 'مسیر تصویر معتبر نیست.',
            ], 422);
        }

        Storage::disk('public')->delete($path);

        return response()->json([
            'success' => true,
        ]);
    }

    private function vlidator(){
        return [
            'fullName'=> ['required', 'string', 'max:255'],
            'bio'=> ['nullable', 'string'],
            'image'=> ['nullable', 'image', 'max:2048']
        ];
    }

    private function message(){
        return [
            'fullName.required'=> 'وارد کردن نام الزامی است',
            'fullName.string'=> 'نام فقط باید رشته باشد',
            'fullName.max'=> 'نام نهایتا باید 255 کاراکتر باشد',
            'bio.string'=> 'درباره نویسنده باید رشته باشد',
            'image.image'=> 'لطفا تصویر وارد کنید',
            'image.max'=> 'حجم تصویر باید کمتر از 2 مگابایت باشد',
        ];
    }

    private function renderImages($datas, $status){
        if($status == 'list'){
            foreach($datas as $data){
                if(!$data->image){
                    $data->image = 'default.png';
                }
            }
        } 
        if($status == 'single'){
            if(!$datas->image){
                $datas->image = 'default.png';
            }
        }
        return $datas;
    }

    // methods

    public function create()
    {
        return view('admin.writer.create');
    }

    public function store(Request $request){
        $validated = $request->validate($this->vlidator(), $this->message());
        if(isset($validated['image'])){
            $name = time()."_".$validated['image']->getClientOriginalName();
            $validated['image'] = $validated['image']->storeAs('writers', $name, 'public');
        }
        $writer = writer::create([
            'fullName'=> $validated['fullName'],
            'bio' => $validated['bio'] ?? null,
            'image' => $validated['image'] ?? null,
        ]);
        return redirect()->back()->with('success', "نویسنده «{$writer->fullName}» ایجاد شد.");
    }

    public function adminList(){
        $writers = $this->renderImages(writer::all(), 'list');
        return view('admin.writer.list', ['writers'=>$writers]);
    }

    public function adminSingle(writer $writer){
        $data = $this->renderImages($writer, 'single');
        return view('admin.writer.single', ['writer'=>$data]);
    }

    public function edit(writer $writer){
        $writer = $this->renderImages($writer, 'single');
        return view('admin.writer.edit', ['writer'=>$writer]);
    }

    public function update(Request $request, writer $writer){
        $validated = $request->validate($this->vlidator(), $this->message());
        if(isset($validated['image'])){
            if($writer->image){
                Storage::disk('public')->delete($writer->image);
            }
            $name = time().'_'.$validate['image']->getClientOriginalName();
            $writer->image = $validate['image']->storeAs('writers', $name, 'public');
        }
        $writer->fullName = $validated['fullName'];
        $writer->bio = $validated['bio'];
        $writer->save();
        return to_route('writer.adminList')->with('success', "نویسنده {$writer->fullName} بروز شد.");
    }

    public function delete(writer $writer){
        if($writer->image){
            Storage::disk('public')->delete($writer->image);
        }
        $fullName = $writer->fullName;
        $writer->delete();
        return redirect()->back()->with('message', "نویسنده {$fullName} حذف شد.");
    }
}
