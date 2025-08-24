<?php

namespace App\Livewire;
use Livewire\WithFileUploads;
use thiagoalessio\TesseractOCR\TesseractOCR;
use Livewire\Component;
use App\Models\Pharmacist;


class MedicineSearch extends Component
{
    use WithFileUploads;

    public $input;
    public $image;
    public $extractedText = '';
    public $pharmacies = [];

    public function get_parmacies()
    {
        $this->pharmacies = Pharmacist::whereHas('medicines', function ($query) {
            $query->where('name', 'like', '%' . $this->input . '%');
        })->get();
        $this->dispatch("confirm", pharmacy: $this->pharmacies);
    }
    public function save()
    {
        $this->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,jfif|max:1024',
        ]);
    
        try {
            $originalName = $this->image->getClientOriginalName();
            $fileName = time().'_'.preg_replace('/[^A-Za-z0-9\._]/', '', $originalName);
            
            $filePath = $this->image->storeAs('images', $fileName, 'upload_image');
            
            $fullPath = public_path('admin_assets/img/images/'.$fileName);
            
            $tesseract = new TesseractOCR($fullPath);
            $this->extractedText = $tesseract->run();
            \Log::info('Extracted text:', [$this->extractedText]);
                        $this->pharmacies = Pharmacist::whereHas('medicines', function ($query) {
                $query->where('name', 'like', '%' . $this->extractedText . '%');
            })->get();

            $this->dispatch("confirm", pharmacy: $this->pharmacies);

            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
                     
        } catch (\Exception $e) {
            dd($e->getMessage());
            session()->flash('error', 'Error processing file: '.$e->getMessage());
        }
    }
    
    public function render()
    {
        return view('livewire.medicine-search');
    }
}
