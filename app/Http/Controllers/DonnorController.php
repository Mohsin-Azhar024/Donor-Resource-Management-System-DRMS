<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Exports\DonnorExport;
use App\Exports\AdmissionExport;
use App\Exports\StaffExport;
use App\Exports\ExpenseExport;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class DonnorController extends Controller
{
    public function login(Request $request)
    {
        // Validate the form data
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);
    
        // Attempt to authenticate the user
        $user = DB::table('admin')->where('username', $request->username)->first();
    
        if (!$user || !$this->passwordMatches($request->password, $user->password)) {
            // Authentication failed...
            return back()->withErrors(['username' => 'Invalid username or password.']);
        }
    
        // Authentication successful
        // New session ID after login (prevents session fixation)
        $request->session()->regenerate();

        // Set username in session
        $request->session()->put('loginId', $user->username);

        // Redirect to the welcome route or any other route you prefer
        return redirect()->route('welcome');
    }

    /**
     * Compare a password with its stored hash. Old plain-text values are
     * refused: run "php artisan admin:hash-passwords" once to convert them.
     */
    private function passwordMatches(string $password, ?string $storedHash): bool
    {
        if (!$storedHash || password_get_info($storedHash)['algo'] === null) {
            return false;
        }

        return Hash::check($password, $storedHash);
    }

    /**
     * Store an uploaded picture under a unique name. The public demo takes no files.
     */
    private function storeUpload(Request $request, string $field): ?string
    {
        if (config('drms.demo') || ! $request->hasFile($field)) {
            return null;
        }

        $file = $request->file($field);
        $name = Str::uuid() . '.' . $file->extension();
        $file->move(public_path('upload'), $name);

        return $name;
    }

    /**
     * Send an email and return a sentence for the user. A mail problem
     * must not look like a failed payment, because the payment is already saved.
     */
    private function sendEmail(string $view, array $data, string $to, string $subject): string
    {
        try {
            Mail::send($view, $data, fn ($message) => $message->to($to)->subject($subject));
        } catch (\Throwable $e) {
            report($e);

            return 'The email could not be sent.';
        }

        return config('drms.demo') ? 'Demo: no real email is sent.' : 'The email was sent.';
    }

    public function filter(Request $request)
    {
        $query = DB::table('donnor');
    
        // Apply Start Date Filter
        if ($request->has('start_date') && $request->start_date) {
            $query->where('added_on', '>=', $request->start_date);
        }
    
        // Apply End Date Filter
        if ($request->has('end_date') && $request->end_date) {
            $query->where('added_on', '<=', $request->end_date);
        }
    
        // Apply Donnor Type Filter
        if ($request->has('donnor_type') && $request->donnor_type) {
            $query->where('donnor_type', $request->donnor_type);
        }
    
        // Fetch donors with filters applied
        $donnors = $query->orderBy('id', 'desc')->get();
    
        $totalDonations = 0;

        foreach ($donnors as $donnor) {
            // Fetch total donation amount
            $donnorQuery = DB::table('payment')
                ->where('donnor_id', $donnor->id);
    
            if ($request->has('start_date') && $request->start_date) {
                $donnorQuery->where('added_on', '>=', $request->start_date);
            }
    
            if ($request->has('end_date') && $request->end_date) {
                $donnorQuery->where('added_on', '<=', $request->end_date);
            }
    
            $donnor->total_amount = $donnorQuery->sum('amount') ?? 0;
            $totalDonations += $donnor->total_amount;
    
            // Fetch last payment date within date range
            $lastPaymentQuery = DB::table('payment')
                ->where('donnor_id', $donnor->id);

            if ($request->has('start_date') && $request->start_date) {
                $lastPaymentQuery->where('added_on', '>=', $request->start_date);
            }

            if ($request->has('end_date') && $request->end_date) {
                $lastPaymentQuery->where('added_on', '<=', $request->end_date);
            }

            $lastPaymentDate = $lastPaymentQuery->orderBy('added_on', 'desc')->value('added_on');

            $donnor->last_payment_date = $lastPaymentDate 
                ? Carbon::parse($lastPaymentDate)->format('d-M-Y H:i:s') 
                : 'null';
    
            // Format added_on date
            $donnor->added_on = $donnor->added_on 
                ? Carbon::parse($donnor->added_on)->format('d-M-Y H:i:s') 
                : 'null';
        }
    
        return response()->json([
            'donnors' => $donnors,
            'totalDonations' => $totalDonations
        ]);
    }
    
    
    
    public function logout()
    {
        if(Session::has('loginId')){
            Session::invalidate();
            Session::regenerateToken();
        }

        return redirect('login');
    }
   // Import the DB facade at the top of the controller file
   public function welcome(Request $request)
   {
       // Fetch total donors count
       $totalDonors = DB::table('donnor')->count();
   
       // Fetch total students count
       $totalStudents = DB::table('admission')->count();
   
       // Fetch total amount received monthly from payments table
       $totalAmountReceived = DB::table('payment')
           ->whereYear('added_on', Carbon::now()->year)
           ->whereMonth('added_on', Carbon::now()->month)
           ->sum('amount');
   
       // Fetch total payments created this month
       $totalPaymentsThisMonth = DB::table('payment')
           ->whereYear('added_on', Carbon::now()->year)
           ->whereMonth('added_on', Carbon::now()->month)
           ->count();
   
       // Fetch top 5 recent payments records with donor name and email
       $topRecentPayments = DB::table('payment')
           ->join('donnor', 'payment.donnor_id', '=', 'donnor.id')
           ->select('payment.amount', 'payment.added_on', 'donnor.name', 'donnor.email')
           ->orderBy('payment.added_on', 'desc')
           ->take(5)
           ->get();
   
       // Format dates using Carbon for proper display
       foreach ($topRecentPayments as $payment) {
           $payment->added_on = Carbon::parse($payment->added_on)->format('d-M-Y H:i:s');
       }
   
       // Donations and expenses of the last six months, for the chart
       $monthly = collect(range(5, 0))->map(function ($back) {
           $start = Carbon::now()->startOfMonth()->subMonths($back);
           $range = [$start->toDateTimeString(), $start->copy()->endOfMonth()->toDateTimeString()];

           return [
               'label' => $start->format('M Y'),
               'donations' => (float) DB::table('payment')->whereBetween('added_on', $range)->sum('amount'),
               'expenses' => (float) DB::table('expense')->whereBetween('added_on', $range)->sum('amount'),
           ];
       });

       // Prepare data to pass to the view
       $data = [
           'monthly' => $monthly,
           'totalDonors' => $totalDonors,
           'totalStudents' => $totalStudents,
           'totalAmountReceived' => $totalAmountReceived,
           'totalPaymentsThisMonth' => $totalPaymentsThisMonth,
           'topRecentPayments' => $topRecentPayments,
       ];

       // Return view with compact data
       return view('welcome', compact('data'));
   }

   public function payments(Request $request)
   {
       // Fetch payments data with joins and select fields
       $payments = DB::table('payment')
           ->join('donnor', 'payment.donnor_id', '=', 'donnor.id')
           ->select('payment.id','payment.amount', 'payment.added_on', 'donnor.name', 'donnor.email')
           ->orderBy('payment.added_on', 'desc')
           ->get();
   
       // Format dates using Carbon for proper display
       foreach ($payments as $payment) {
           $payment->added_on = Carbon::parse($payment->added_on)->format('d-M-Y H:i:s');
       }
   
       // Pass $payments data to the view named 'payments'
       return view('payments', compact('payments'));
   }
   
   public function store(Request $request)
{
    $validatedData = $request->validate([
        'donor_type' => 'required|in:temporary,permanent',
        'name' => 'nullable|string|max:255',
        'email' => 'nullable|email|unique:donnor,email',
        'address' => 'nullable|string|max:255',
        'mobile' => 'nullable|digits_between:10,15',
        'sno' => 'nullable|string|max:255',
        'fixed_donation' => 'nullable',
        'payment_amount' => 'required_if:donor_type,temporary|nullable|numeric|min:0',
        'received_by' => 'required_if:donor_type,temporary|nullable|string',
        'date' => 'required|date',
    ]);

    // Insert data into the Donor table
    $donorId = DB::table('donnor')->insertGetId([
        'donnor_type' => $validatedData['donor_type'],
        'name' => $validatedData['name'],
        'email' => $validatedData['email'],
        'address' => $validatedData['address'],
        'mobile' => $validatedData['mobile'],
        'sno' => $validatedData['sno'],
        'fixed_donation' => $validatedData['fixed_donation'],
        'added_on' => $validatedData['date'],
    ]);

    // If the donor is temporary, handle the payment
    if ($validatedData['donor_type'] === 'temporary') {
        $paymentData = [
            'donnor_id' => $donorId,
            'amount' => $request->input('payment_amount'),
            'payment_method' => $request->input('payment_type'),
            'transaction_id' => $request->input('transaction_id'),
            'invoice_id' => $request->input('invoice_id'),
            'received_by' => $request->input('received_by'),
            'added_on' => $validatedData['date'],
        ];

        // Insert payment data into the Payment table
        DB::table('payment')->insert($paymentData);
    }

    return redirect()->back()->with('success', 'Donor added successfully!');
}

public function payment_update(Request $request)
{
    $request->validate([
        'id' => 'required|integer',
        'amount' => 'required|numeric|min:0',
        'payment_type' => 'required|string|max:255',
        'transaction_id' => 'nullable|string|max:255',
        'invoice_id' => 'nullable|string|max:255',
        'received_by' => 'required|string|max:255',
    ]);

    DB::table('payment')
        ->where('id', $request->id)
        ->update([
            'amount' => $request->amount,
            'payment_method' => $request->payment_type,
            'transaction_id' => $request->transaction_id,
            'invoice_id' => $request->invoice_id,
            'received_by' => $request->received_by
        ]);

    return response()->json(['message' => 'Payment updated successfully!']);
}

   public function store_admissions(Request $request)
   {
       // Validate incoming request data
       $validatedData = $request->validate([
           'name' => 'required|string|max:255',
           'father_name' => 'required|string|max:255',
           'bform' => 'required',
           'father_cnic' => 'required',
           'mother_name' => 'required',
           'mother_cnic' => 'nullable',
           'student_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
           'student_case' => 'required',
           'certificate_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
           'institution' => 'nullable',
           'tutor' => 'nullable',
           'house' => 'nullable',
           'email' => 'nullable|email|unique:admission,email',
           'address' => 'required|string|max:255',
           'mobile' => 'required|digits_between:10,15',
           'class' => 'required|string|max:50',
           'section' => 'nullable|string|max:50',
           'attendance' => 'nullable|string|max:255',
           'monthly_scholarship' => 'nullable|string|max:255',
           'test_report' => 'nullable|string|max:255',
           'date' => 'required|date', // Add validation for the date field
       ]);
   
       $imagePath = $this->storeUpload($request, 'student_image');
       $imageCertificatePath = $this->storeUpload($request, 'certificate_image');
   
       // Insert data into the database
       $admissionId = DB::table('admission')->insertGetId([
           'name' => $validatedData['name'],
           'bform' => $validatedData['bform'],
           'father_name' => $validatedData['father_name'],
           'father_cnic' => $validatedData['father_cnic'],
           'mother_name' => $validatedData['mother_name'],
           'mother_cnic' => $validatedData['mother_cnic'],
           'student_image' => $imagePath,
           'student_case' => $validatedData['student_case'],
           'certificate_image' => $imageCertificatePath,
           'institution' => $validatedData['institution'],
           'tutor' => $validatedData['tutor'],
           'house' => $validatedData['house'],
           'email' => $validatedData['email'],
           'address' => $validatedData['address'],
           'mobile' => $validatedData['mobile'],
           'class' => $validatedData['class'],
           'section' => $validatedData['section'],
           'attendance' => $validatedData['attendance'],
           'monthly_scholarship' => $validatedData['monthly_scholarship'],
           'test_result' => $validatedData['test_report'],
           'added_on' => $validatedData['date'], // Include the date field
       ]);
   
       // Return a success or error message based on the outcome
       if ($admissionId) {
           return redirect()->back()->with('success', 'Admission added successfully!');
       } else {
           return redirect()->back()->with('error', 'Failed to add admission. Please try again.');
       }
   }
   


   public function donnors(Request $request)
   {
       // Fetch all donors ordered by id descending
       $donnors = DB::table('donnor')->orderBy('id', 'desc')->get();
   
       // Initialize total donations variable
       $totalDonations = 0;
   
       // Iterate over each donor to fetch total amount and last payment date
       foreach ($donnors as $donnor) {
           // Build payment query
           $paymentQuery = DB::table('payment')->where('donnor_id', $donnor->id);
           
           // Apply date filters if provided
           if ($request->has('start_date') && $request->start_date) {
               $paymentQuery->where('added_on', '>=', $request->start_date);
           }
           if ($request->has('end_date') && $request->end_date) {
               $paymentQuery->where('added_on', '<=', $request->end_date);
           }
   
           // Fetch total amount for this donor
           $totalAmount = $paymentQuery->sum('amount');
           $totalDonations += $totalAmount;
   
           // Fetch last payment date
           $lastPaymentDate = DB::table('payment')
                               ->where('donnor_id', $donnor->id)
                               ->orderBy('added_on', 'desc')
                               ->value('added_on');
   
           // Add total amount and last payment date to donor object
           $donnor->total_amount = $totalAmount;
           $donnor->last_payment_date = $lastPaymentDate 
                                        ? Carbon::parse($lastPaymentDate)->format('d-M-Y H:i:s') 
                                        : null;
           $donnor->added_on = $donnor->added_on 
                               ? Carbon::parse($donnor->added_on)->format('d-M-Y H:i:s') 
                               : null;
       }
   
       // Return view with compact data including total donations
       return view('donnors', compact('donnors', 'totalDonations'));
   }
   




public function edit($id)
{
    $donnor = DB::table('donnor')->where('id', $id)->first();

    if (!$donnor) {
        // Handle case where donor with $id does not exist
        return redirect()->back()->with('error', 'Donor not found.');
    }

    return view('edit_donnor', compact('donnor'));
}

public function admission_edit($id)
{
    $admission = DB::table('admission')->where('id', $id)->first();

    if (!$admission) {
        // Handle case where donor with $id does not exist
        return redirect()->back()->with('error', 'Admission not found.');
    }

    return view('edit_admission', compact('admission'));
}
public function expense_edit($id)
{
    $expense = DB::table('expense')->where('id', $id)->first();
    $staffs = DB::table('staff')
    ->orderBy('id', 'desc')
    ->get();
    if (!$expense) {
        // Handle case where donor with $id does not exist
        return redirect()->back()->with('error', 'Expense not found.');
    }

    return view('edit_expense', compact('expense','staffs'));
}
public function staff_edit($id)
{
    $staff = DB::table('staff')->where('id', $id)->first();

    if (!$staff) {
        // Handle case where donor with $id does not exist
        return redirect()->back()->with('error', 'Staff not found.');
    }

    return view('edit_staff', compact('staff'));
}
public function update(Request $request)
{
    $validatedData = $request->validate([
        'donor_type' => 'required|in:temporary,permanent',
        'name' => 'required|string|max:255',
        'email' => 'nullable|email',
        'address' => 'required|string|max:255',
        'mobile' => 'required|digits_between:10,15',
        'sno' => 'nullable|string|max:255',
        'fixed_donation' => 'nullable',

    ]);

    // Update the donor record in the database
    DB::table('donnor')
        ->where('id', $request->id)
        ->update([
            'donnor_type' => $validatedData['donor_type'],
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'address' => $validatedData['address'],
            'mobile' => $validatedData['mobile'],
            'sno' => $validatedData['sno'],
            'fixed_donation' => $validatedData['fixed_donation'],
        ]);

    // Redirect back with a success message
    return redirect()->back()->with('success', 'Donor updated successfully!');
}

public function admission_update(Request $request)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'father_name' => 'required|string|max:255',
        'bform' => 'required|string|max:50',
        'father_cnic' => 'required|string|max:50',
        'mother_name' => 'required|string|max:255',
        'mother_cnic' => 'nullable|string|max:50',
        'student_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        'student_case' => 'required|string|max:255',
        'certificate_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        'institution' => 'nullable|string|max:255',
        'tutor' => 'nullable|string|max:255',
        'house' => 'nullable|string|max:255',
        'email' => 'nullable|email',
        'address' => 'required|string|max:255',
        'mobile' => 'required|digits_between:10,15',
        'class' => 'required|string|max:50',
        'section' => 'nullable|string|max:50',
        'attendance' => 'nullable|string|max:255',
        'monthly_scholarship' => 'nullable|string|max:255',
        'test_report' => 'nullable|string|max:255',
    ]);

    // Keep the stored pictures when no new file is uploaded
    $current = DB::table('admission')->where('id', $request->id)->first();
    $imagePath = $this->storeUpload($request, 'student_image') ?? $current?->student_image;
    $imageCertificatePath = $this->storeUpload($request, 'certificate_image') ?? $current?->certificate_image;

    // Update the admission record in the database
    DB::table('admission')
        ->where('id', $request->id)
        ->update([
            'name' => $validatedData['name'],
            'bform' => $validatedData['bform'],
            'father_name' => $validatedData['father_name'],
            'father_cnic' => $validatedData['father_cnic'],
            'mother_name' => $validatedData['mother_name'],
            'mother_cnic' => $validatedData['mother_cnic'],
            'student_image' => $imagePath,
            'student_case' => $validatedData['student_case'],
            'certificate_image' => $imageCertificatePath,
            'institution' => $validatedData['institution'],
            'tutor' => $validatedData['tutor'],
            'house' => $validatedData['house'],
            'email' => $validatedData['email'],
            'address' => $validatedData['address'],
            'mobile' => $validatedData['mobile'],
            'class' => $validatedData['class'],
            'section' => $validatedData['section'],
            'attendance' => $validatedData['attendance'],
            'monthly_scholarship' => $validatedData['monthly_scholarship'],
            'test_result' => $validatedData['test_report'],
        ]);

    // Redirect back with a success message
    return redirect()->back()->with('success', 'Admission updated successfully!');
}


public function expense_update(Request $request)
{
    $validatedData = $request->validate([
        'expense_name' => 'required|string|max:255',
        'expense_desc' => 'nullable', // Adjusted to match the table name 'admissions'
        'amount' => 'required',
        'payment_type' => 'required|string|max:255',
        'transaction_id' => 'nullable', // Adjusted to match the table name 'admissions'
        'bill_no' => 'nullable', // Adjusted to match the table name 'admissions'
        'expensed_by' => 'required|string|max:255',
   ]);

    // Update the donor record in the database
    DB::table('expense')
        ->where('id', $request->id)
        ->update([
        'expense_name' => $validatedData['expense_name'],
        'expense_desc' => $validatedData['expense_desc'], // Insert father_name into the 'admissions' table
        'amount' => $validatedData['amount'],
        'payment_type' => $validatedData['payment_type'],
        'transaction_id' => $validatedData['transaction_id'],
        'bill_no' => $validatedData['bill_no'],
        'expensed_by' => $validatedData['expensed_by'],
        ]);

    // Redirect back with a success message
    return redirect()->back()->with('success', 'Expense updated successfully!');
}
public function staff_update(Request $request)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'nullable|email', // Adjusted to match the table name 'admissions'
        'mobile' => 'required|digits_between:10,15',
       ]);

    // Update the donor record in the database
    DB::table('staff')
        ->where('id', $request->id)
        ->update([
            'name' => $validatedData['name'],
        'email' => $validatedData['email'],
        'mobile' => $validatedData['mobile'],
      ]);

    // Redirect back with a success message
    return redirect()->back()->with('success', 'Staff updated successfully!');
}
public function payment(Request $request, $id)
{
    // Fetch payment information
    $payments = DB::table('payment')
        ->where('donnor_id', $id)
        ->orderBy('id', 'desc')
        ->get();

    $staffs = DB::table('staff')
        ->get();    

    // Fetch donor information
    $donor = DB::table('donnor')
        ->where('id', $id)
        ->first();

    // Check if payments are found
    if (!$payments->isEmpty()) {
        // Format date and time using Carbon (assuming 'added_on' is a datetime column)
        foreach ($payments as $payment) {
            $payment->formatted_added_on = Carbon::parse($payment->added_on)->format('d-M-Y H:i:s');
        }
    }

    // Pass formatted data to the view (use collection for consistency)
    $data = compact('payments', 'donor','staffs');

    return view('payment', $data);
}

public function stationary(Request $request, $id)
{
    // Fetch payment information
    $stationarys = DB::table('stationary')
        ->where('admission_id', $id)
        ->orderBy('id', 'desc')
        ->get();


    // Fetch donor information
    $admission = DB::table('admission')
        ->where('id', $id)
        ->first();

    // Check if payments are found
    if (!$stationarys->isEmpty()) {
        // Format date and time using Carbon (assuming 'added_on' is a datetime column)
        foreach ($stationarys as $stationary) {
            $stationary->formatted_added_on = Carbon::parse($stationary->added_on)->format('d-M-Y H:i:s');
        }
    }

    // Pass formatted data to the view (use collection for consistency)
    $data = compact('stationarys', 'admission');

    return view('stationary', $data);
}


public function create_payment(Request $request)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'amount' => 'required',
        'payment_type' => 'required',
        'transaction_id' => 'nullable',
        'invoice_id' => 'nullable',
        'received_by' => 'required',
        'date' => 'required|date', // Add validation for date
    ]);

    // Insert payment record into the database
    $paymentId = DB::table('payment')->insertGetId([
        'donnor_id' => $request->id, // Assuming donor_id is the correct column name in the payments table
        'amount' => $validatedData['amount'],
        'payment_method' => $validatedData['payment_type'],
        'transaction_id' => $validatedData['transaction_id'],
        'invoice_id' => $validatedData['invoice_id'],
        'received_by' => $validatedData['received_by'],
        'added_on' => $validatedData['date'], // Use the date provided in the form
    ]);

    if ($paymentId) {
        // Fetch donor details
        $donor = DB::table('donnor')
            ->where('id', $request->id)
            ->first();

        // Data to be passed to the email view
        $data = [
            'name' => $donor->name,
            'amount' => $validatedData['amount'],
            'added_on' => $validatedData['date'], // Pass the date to the email view
        ];

        // Email recipient
        $toEmail = $donor->email;

        // Send email using Mail facade
        if($toEmail){
            $sent = $this->sendEmail('payment_email', $data, $toEmail, 'Payment Received');

            return redirect()->back()->with('success', 'Payment added successfully. ' . $sent);
        } else {
            return redirect()->back()->with('success', 'Payment added successfully');
        }
    } else {
        // Handle failure to insert payment record
        return redirect()->back()->with('error', 'Failed to add payment.');
    }
}




public function create_stationary(Request $request)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'amount' => 'required|numeric', // Ensure amount is numeric
        'stationary_product' => 'required|string|max:255', // Ensure product name is a string
        'transaction_id' => 'nullable|numeric', // Ensure transaction_id is numeric if provided
        'invoice_id' => 'nullable|string|max:255', // Ensure invoice_id is a string if provided
        'date' => 'required|date', // Validate date field
    ]);

    // Insert payment record into the database
    $stationaryId = DB::table('stationary')->insertGetId([
        'admission_id' => $request->id, // Assuming admission_id is the correct column name
        'amount' => $validatedData['amount'],
        'stationary_product' => $validatedData['stationary_product'],
        'transaction_id' => $validatedData['transaction_id'],
        'invoice_id' => $validatedData['invoice_id'],
        'added_on' => $validatedData['date'], // Insert current timestamp for added_on field
    ]);

    if ($stationaryId) {
        return redirect()->back()->with('success', 'Stationery added successfully.');
    } else {
        // Handle failure to insert payment record
        return redirect()->back()->with('error', 'Failed to add stationery.');
    }
}


public function payment_delete($id)
{

    // Delete the donor record
    DB::table('payment')
        ->where('id', $id)
        ->delete();

    // Redirect back with a success message
    return redirect()->back()->with('success', 'Payment deleted successfully!');
}


public function stationary_delete($id)
{

    // Delete the donor record
    DB::table('stationary')
        ->where('id', $id)
        ->delete();

    // Redirect back with a success message
    return redirect()->back()->with('success', 'Stationery deleted successfully!');
}

public function staff(Request $request)
{
    // Fetch staff information ordered by id descending
    $staffs = DB::table('staff')
        ->orderBy('id', 'desc')
        ->get();

    // Fetch total amount received by each staff member from payment table
    // Join with donnor table to ensure we only count valid donations
    $payments = DB::table('payment')
        ->select('staff.name', DB::raw('SUM(payment.amount) as total_amount_received'))
        ->join('staff', 'payment.received_by', '=', 'staff.name')
        ->join('donnor', 'payment.donnor_id', '=', 'donnor.id') 
        ->groupBy('staff.name')
        ->orderBy('staff.name')
        ->get();

    $expenses = DB::table('expense')
        ->select('staff.name', DB::raw('SUM(expense.amount) as total_amount_expensed'))
        ->join('staff', 'expense.expensed_by', '=', 'staff.name')
        ->groupBy('staff.name')
        ->orderBy('staff.name')
        ->get();    
    
    // Pass formatted data to the view
    $data = [
        'staffs' => $staffs,
        'payments' => $payments,
        'expenses' => $expenses,
    ];

    return view('staff', $data);
}

public function show($id)
{
    // Fetch staff details
    $staff = DB::table('staff')->where('id', $id)->first();

    if (!$staff) {
        return redirect()->back()->with('error', 'Staff not found.');
    }

    // Fetch donations (payments received by the staff) and join with donor table
    // Using the same join logic as in staff() method for consistency
    $donations = DB::table('payment')
        ->join('donnor', 'payment.donnor_id', '=', 'donnor.id')
        ->where('payment.received_by', $staff->name)
        ->orderBy('payment.added_on', 'desc')
        ->select(
            'payment.*',
            'donnor.name as donor_name',
            'donnor.donnor_type',
            'donnor.mobile',
            'donnor.email'
        )
        ->get();

    // Fetch expenses (expenses made by the staff)
    $expenses = DB::table('expense')
        ->where('expensed_by', $staff->name)
        ->orderBy('added_on', 'desc')
        ->get();

    // Calculate total donations for consistency check
    $total_donations = $donations->sum('amount');

    return view('staff_details', compact('staff', 'donations', 'expenses', 'total_donations'));
}


public function add_expense(Request $request)
{
    // Fetch staff information ordered by id descending
    $staffs = DB::table('staff')
        ->orderBy('id', 'desc')
        ->get();

    $data = [
        'staffs' => $staffs,
    ];

    return view('add_expense', $data);
}
public function expence(Request $request)
{
    // Fetch all expenses ordered by id descending
    $expenses = DB::table('expense')
        ->orderBy('id', 'desc')
        ->get();

    // Calculate the overall total expense
    $total_expense = DB::table('expense')->sum('amount');

    // Pass formatted data to the view
    $data = [
        'expenses' => $expenses,
        'total_expense' => $total_expense,
    ];

    return view('expense', $data);
}


public function store_staff(Request $request)
{
    // Validate incoming request data
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'nullable|email', // Adjusted to match the table name 'admissions'
        'mobile' => 'required|digits_between:10,15',
   ]);

    // Insert data using the DB facade
    $admissionId = DB::table('staff')->insertGetId([
        'name' => $validatedData['name'],
        'email' => $validatedData['email'],
        'mobile' => $validatedData['mobile'],
      ]);

    return redirect()->back()->with('success', 'Staff added successfully!');
}

public function store_expense(Request $request)
{
    // Validate incoming request data
    $validatedData = $request->validate([
        'expense_name' => 'required|string|max:255',
        'expense_desc' => 'nullable',
        'amount' => 'required|numeric',
        'payment_type' => 'required|string|max:255',
        'transaction_id' => 'nullable|string|max:255',
        'bill_no' => 'nullable|string|max:255',
        'expensed_by' => 'required|string|max:255',
        'expense_date' => 'required|date', // Validation for the date field
    ]);

    // Insert data using the DB facade
    $expenseId = DB::table('expense')->insertGetId([
        'expense_name' => $validatedData['expense_name'],
        'expense_desc' => $validatedData['expense_desc'],
        'amount' => $validatedData['amount'],
        'payment_type' => $validatedData['payment_type'],
        'transaction_id' => $validatedData['transaction_id'],
        'bill_no' => $validatedData['bill_no'],
        'expensed_by' => $validatedData['expensed_by'],
        'added_on' => $validatedData['expense_date'], // Inserting the date field
    ]);

    return redirect()->back()->with('success', 'Expense added successfully!');
}

public function admission_delete($id)
{

    // Delete the donor record
    DB::table('admission')
        ->where('id', $id)
        ->delete();

    // Redirect back with a success message
    return redirect()->back()->with('success', 'Admission deleted successfully!');
}
public function expense_delete($id)
{

    // Delete the donor record
    DB::table('expense')
        ->where('id', $id)
        ->delete();

    // Redirect back with a success message
    return redirect()->back()->with('success', 'Expense deleted successfully!');
}
public function staff_delete($id)
{

    // Delete the donor record
    DB::table('staff')
        ->where('id', $id)
        ->delete();

    // Redirect back with a success message
    return redirect()->back()->with('success', 'Staff deleted successfully!');
}
public function delete($id)
{

    // Delete the donor record
    DB::table('donnor')
        ->where('id', $id)
        ->delete();

    // Redirect back with a success message
    return redirect()->back()->with('success', 'Donor deleted successfully!');
}



public function admission(Request $request)
{
    // Fetch all admissions ordered by id descending along with the total stationary amount for each student
    $admissions = DB::table('admission')
        ->leftJoin('stationary', 'admission.id', '=', 'stationary.admission_id')
        ->select(
            'admission.id',
            'admission.name',
            'admission.bform',
            'admission.father_cnic',
            'admission.mother_name',
            'admission.mother_cnic',
            'admission.student_image',
            'admission.student_case',
            'admission.certificate_image',
            'admission.email',
            'admission.father_name',
            'admission.address',
            'admission.class',
            'admission.section',
            'admission.attendance',
            'admission.monthly_scholarship',
            'admission.test_result',
            'admission.mobile',
            'admission.institution',
            'admission.tutor',
            'admission.house',
            'admission.added_on',
            DB::raw('SUM(stationary.amount) as total_stationary_amount')
        )
        ->groupBy(
            'admission.id',
            'admission.name',
            'admission.bform',
            'admission.father_cnic',
            'admission.mother_name',
            'admission.mother_cnic',
            'admission.student_image',
            'admission.student_case',
            'admission.certificate_image',
            'admission.email',
            'admission.father_name',
            'admission.address',
            'admission.class',
            'admission.section',
            'admission.attendance',
            'admission.monthly_scholarship',
            'admission.test_result',
            'admission.mobile',
            'admission.institution',
            'admission.tutor',
            'admission.house',
            'admission.added_on'
        )
        ->orderBy('admission.id', 'desc')
        ->get();

    // Return view with compact data
    return view('admission', compact('admissions'));
}

public function send_report(Request $request)
{
    $id = $request->id; // Assuming you're passing the admission ID through the request

    // Fetch admission details based on ID
    $admission = DB::table('admission')->where('id', $id)->first();

    if (!$admission) {
        // Handle the case where admission record is not found
        abort(404, 'Admission record not found');
    }

    // Prepare data to pass to the view
    $data = [
        'name' => $admission->name,
        'attendance' => $admission->attendance,
        'test_result' => $admission->test_result,
    ];

    $user['to'] = $admission->email;
if($user['to']){
    // Send email using Mail facade
    $sent = $this->sendEmail('report_email', $data, $user['to'], 'Monthly Report');

    return redirect()->back()->with('success', 'Monthly report created. ' . $sent);
}else{
    return redirect()->back()->with('error', 'This student has no email address.');

}
}

public function staff_filter(Request $request)
{
    // Get the start and end date from the request
    $startDate = $request->input('start_date');
    $endDate = $request->input('end_date');

    // Start building the query using DB facade for staff table
    $query = DB::table('staff');

    // Apply filters if start_date is provided
    if ($startDate) {
        $query->where('added_on', '>=', $startDate);
    }

    // Apply filters if end_date is provided
    if ($endDate) {
        $query->where('added_on', '<=', $endDate);
    }

    // Execute the query and get the results for filtered staff data
    $staffs = $query->get();

    // Fetch total amount received by each staff member, filtering by date range
    $paymentsQuery = DB::table('payment')
        ->select('staff.name', DB::raw('SUM(payment.amount) as total_amount_received'))
        ->join('staff', 'payment.received_by', '=', 'staff.name')
        ->groupBy('staff.name')
        ->orderBy('staff.name');

    // Apply date range filter to payments if provided
    if ($startDate && $endDate) {
        $paymentsQuery->whereBetween('payment.added_on', [$startDate, $endDate]); // assuming `created_at` is the date field
    }

    $payments = $paymentsQuery->get();

    // Fetch total amount expensed by each staff member, filtering by date range
    $expensesQuery = DB::table('expense')
        ->select('staff.name', DB::raw('SUM(expense.amount) as total_amount_expensed'))
        ->join('staff', 'expense.expensed_by', '=', 'staff.name')
        ->groupBy('staff.name')
        ->orderBy('staff.name');

    // Apply date range filter to expenses if provided
    if ($startDate && $endDate) {
        $expensesQuery->whereBetween('expense.added_on', [$startDate, $endDate]); // assuming `created_at` is the date field
    }

    $expenses = $expensesQuery->get();

    // Recalculate payments and expenses for each staff in the filtered results
    foreach ($staffs as $staff) {
        // Find the matching payment and expense for this staff
        $staff->total_amount_received = $payments->firstWhere('name', $staff->name)->total_amount_received ?? 0;
        $staff->total_amount_expensed = $expenses->firstWhere('name', $staff->name)->total_amount_expensed ?? 0;
        $staff->net_total = $staff->total_amount_received - $staff->total_amount_expensed;
    }

    // Return the filtered staff data along with payments and expenses as a JSON response
    return response()->json([
        'staffs' => $staffs
    ]);
}


public function expense_filter(Request $request)
{
    $start_date = $request->input('start_date');
    $end_date = $request->input('end_date');

    $query = DB::table('expense');

    if ($start_date && $end_date) {
        $query->whereBetween('added_on', [$start_date, $end_date]);
    }

    $expenses = $query->get();
    
    // Calculate total expenses for the date range
    $totalExpenses = $query->sum('amount');

    return response()->json([
        'expenses' => $expenses,
        'totalExpenses' => $totalExpenses
    ]);
}



public function exportDataInExcel(Request $request)
{
    // Retrieve filter parameters
    $start_date = $request->start_date;
    $end_date = $request->end_date;
    $donnor_type = $request->donnor_type;

    // Determine export format
    $fileExt = $request->type === 'csv' ? 'csv' : ($request->type === 'xls' ? 'xls' : 'xlsx');
    $exportFormat = match ($fileExt) {
        'csv' => \Maatwebsite\Excel\Excel::CSV,
        'xls' => \Maatwebsite\Excel\Excel::XLS,
        default => \Maatwebsite\Excel\Excel::XLSX,
    };

    // Define filename with date
    $filename = "donnor-" . date('d-m-Y') . "." . $fileExt;

    // Start base query
    $query = DB::table('donnor')->orderBy('id', 'desc');

    // Apply filters if provided
    if ($start_date && $end_date) {
        $query->whereBetween('added_on', [$start_date, $end_date]);
    }
    if ($donnor_type) {
        $query->where('donnor_type', $donnor_type);
    }

    $donnors = $query->get();

    // Enrich each donor with total amount, last payment date, and received_by
    foreach ($donnors as $donnor) {
        // Calculate total donation amount
        $totalAmountQuery = DB::table('payment')->where('donnor_id', $donnor->id);
        if ($start_date && $end_date) {
            $totalAmountQuery->whereBetween('added_on', [$start_date, $end_date]);
        }
        $donnor->total_amount = $totalAmountQuery->sum('amount') ?? 0;

        // Find last payment date and received_by
        $lastPaymentQuery = DB::table('payment')->where('donnor_id', $donnor->id);
        if ($start_date && $end_date) {
            $lastPaymentQuery->whereBetween('added_on', [$start_date, $end_date]);
        }
        $lastPayment = $lastPaymentQuery->orderBy('added_on', 'desc')->first();

        $donnor->last_payment_date = $lastPayment?->added_on 
            ? Carbon::parse($lastPayment->added_on)->format('d-M-Y H:i:s') 
            : 'null';

        $donnor->received_by = $lastPayment?->received_by ?? 'null';
    }

    // Pass enriched data to export class
    return Excel::download(new DonnorExport($donnors), $filename, $exportFormat);
}





public function exportAdmissionDataInExcel(Request $request)
{
    if($request->type == 'xlsx'){

        $fileExt = 'xlsx';
        $exportFormat = \Maatwebsite\Excel\Excel::XLSX;
    }
    elseif($request->type == 'csv'){

        $fileExt = 'csv';
        $exportFormat = \Maatwebsite\Excel\Excel::CSV;
    }
    elseif($request->type == 'xls'){

        $fileExt = 'xls';
        $exportFormat = \Maatwebsite\Excel\Excel::XLS;
    }
    else{

        $fileExt = 'xlsx';
        $exportFormat = \Maatwebsite\Excel\Excel::XLSX;
    }


    $filename = "admission-".date('d-m-Y').".".$fileExt;
    return Excel::download(new AdmissionExport, $filename, $exportFormat);
}

public function exportStaffDataInExcel(Request $request)
{
    $start_date = $request->start_date;
    $end_date = $request->end_date;

    // Determine the export file format based on request type
    if ($request->type == 'xlsx') {
        $fileExt = 'xlsx';
        $exportFormat = \Maatwebsite\Excel\Excel::XLSX;
    } elseif ($request->type == 'csv') {
        $fileExt = 'csv';
        $exportFormat = \Maatwebsite\Excel\Excel::CSV;
    } elseif ($request->type == 'xls') {
        $fileExt = 'xls';
        $exportFormat = \Maatwebsite\Excel\Excel::XLS;
    } else {
        $fileExt = 'xlsx';
        $exportFormat = \Maatwebsite\Excel\Excel::XLSX;
    }

    $filename = "staff-" . date('d-m-Y') . "." . $fileExt;

    // Start query for exporting data
    $query = DB::table('staff')
        ->orderBy('id', 'desc'); // Optional: adjust order if needed

    // Apply date filter if provided
    if ($start_date && $end_date) {
        $query->whereBetween('added_on', [$start_date, $end_date]);
    }

    // Execute the query and get the results
    $staff = $query->get();

    // Return the data export
    return Excel::download(new StaffExport($staff), $filename, $exportFormat);
}



public function exportExpenseDataInExcel(Request $request)
{
    // Get the date filter from the request
    $start_date = $request->start_date;
    $end_date = $request->end_date;

    // Determine the file format based on the request
    if ($request->type == 'xlsx') {
        $fileExt = 'xlsx';
        $exportFormat = \Maatwebsite\Excel\Excel::XLSX;
    } elseif ($request->type == 'csv') {
        $fileExt = 'csv';
        $exportFormat = \Maatwebsite\Excel\Excel::CSV;
    } elseif ($request->type == 'xls') {
        $fileExt = 'xls';
        $exportFormat = \Maatwebsite\Excel\Excel::XLS;
    } else {
        $fileExt = 'xlsx';
        $exportFormat = \Maatwebsite\Excel\Excel::XLSX;
    }

    // Set the filename with the current date
    $filename = "expense-" . date('d-m-Y') . "." . $fileExt;

    // Fetch the filtered data and pass it to the export class
    $expensesQuery = DB::table('expense')
        ->leftJoin('staff', 'expense.expensed_by', '=', 'staff.name')
        ->select(
            'expense.id',
            'expense.expense_name',
            'expense.expense_desc',
            'expense.amount',
            'expense.payment_type',
            'expense.transaction_id',
            'expense.bill_no',
            'expense.expensed_by',
            'expense.added_on',
            'staff.name as staff_name'
        );

    // Apply date filter if both start and end dates are provided
    if ($start_date && $end_date) {
        $expensesQuery->whereBetween('expense.added_on', [$start_date, $end_date]);
    }

    // Fetch the data after applying the filter
    $expenses = $expensesQuery->get();

    // Return the Excel download with the filtered expenses
    return Excel::download(new ExpenseExport($expenses), $filename, $exportFormat);
}


}
