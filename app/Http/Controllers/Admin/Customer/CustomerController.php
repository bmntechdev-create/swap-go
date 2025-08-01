<?php

namespace App\Http\Controllers\Admin\Customer;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Customer;
use App\Repositories\Customer\CustomerRepository;
use App\Traits\Toast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Throwable;

class CustomerController extends Controller
{
    use Toast;

    protected $customer_repo;

    public function __construct(CustomerRepository $customer_repo)
    {
        $this->customer_repo = $customer_repo;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Customers/Index', [
            'customers' => $this->customer_repo->getAllCustomers(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Customers/Create', [
            'countries' => Country::get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $this->customer_repo->store($request->all());
        } catch (Throwable $th) {
            DB::rollBack();
            throw $th;
            $this->toast('error', "Error", "Something Went Wrong");
            return back();
        }
        DB::commit();
        $this->toast('success', "Success", "Customer Successfully Created");
        // return redirect()->route('customers.index');
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        return Inertia::render('Customers/Show', [
            'customer' => $customer->load('addresses.country'),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        return Inertia::render('Customers/Edit', [
            'customer' => $customer->load('addresses.country'),
            'countries' => Country::get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        DB::beginTransaction();
        try {
            $this->customer_repo->update($request->all(), $customer);
        } catch (Throwable $th) {
            DB::rollBack();
            throw $th;
            $this->toast('error', "Error", "Something Went Wrong");
            return back();
        }
        DB::commit();
        $this->toast('success', "Success", "Customer Successfully Updated");
        // return redirect()->route('customers.index');
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        DB::beginTransaction();
        try {
            $this->customer_repo->destroy($customer);
        } catch (Throwable $th) {
            DB::rollBack();
            $this->toast('error', "Error", "Something Went Wrong");
            return back();
        }

        DB::commit();
        $this->toast('success', "Success", "Customer Successfully Deleted");
        return back();
    }

    /**
     * Change customer status
     */
    public function changeStatus(Customer $customer)
    {
        DB::beginTransaction();

        try {
            $this->customer_repo->updateStatus($customer);
        } catch (Throwable $th) {
            DB::rollBack();
            $this->toast('error', "Error", "Something Went Wrong");
            return back();
        }

        DB::commit();
        $this->toast('success', "Success", "Customer Status Successfully Updated");
        return back();
    }

    /**
     * Update customer password
     */
    public function updatePassword(Request $request, Customer $customer)
    {
        DB::beginTransaction();

        try {
            // Validate password data using repository
            $validator = $this->customer_repo->validatePasswordData($request->all());

            if ($validator->fails()) {
                DB::rollBack();
                return back()->withErrors($validator)->withInput();
            }

            $this->customer_repo->updatePassword($request->all(), $customer);
        } catch (Throwable $th) {
            DB::rollBack();
            $this->toast('error', "Error", "Something Went Wrong");
            return back();
        }

        DB::commit();
        $this->toast('success', "Success", "Customer Password Successfully Updated");
        return back();
    }

    /**
     * Get customer statistics
     */
    public function statistics()
    {
        $statistics = $this->customer_repo->getCustomerStatistics();

        return response()->json($statistics);
    }
}
