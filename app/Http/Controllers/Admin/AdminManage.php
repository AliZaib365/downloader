<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminManage extends Controller
{
    public function index()
    {
        // Check if the user is authenticated
        if (!Auth::check()) {
            // Redirect to the login page if not authenticated
            return redirect('/admin/login')->with('error', 'Please login to access the dashboard.');
        }
        return view('admin.main-content.dashboard');
    }

    /**
     * Show the admin settings page.
     *
     * @return \Illuminate\View\View
     */
    public function adminSettings()
    {
        return view('admin.main-content.account.account-setting');
    }

    public function accountSettings(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'phoneNumber' => 'required|string|max:15',
            'country' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'zipCode' => 'required|string|max:10',
            'email' => 'required|email|max:255',
            'timeZones' => 'required|string|max:255',
            'currency' => 'required|string',
            'language' => 'required|string|max:255',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->with('error', $validator->errors()->first())->withInput();
        }

        // Update the user's profile
        $user = Auth::user();
        $user->first_name = $request->input('firstName');
        $user->last_name = $request->input('lastName');
        $user->phone = $request->input('phoneNumber');
        $user->country = $request->input('country');
        $user->city = $request->input('city');
        $user->address = $request->input('address');
        $user->postal_code = $request->input('zipCode');
        $user->email = $request->input('email');
        $user->timezone = $request->input('timeZones');
        $user->currency = $request->input('currency');
        $user->language = $request->input('language');
        $user->save();


        return redirect()->back()->with('success', 'Account settings updated successfully!');
    }

    public function accountPassword(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'currentPassword' => 'required|string',
            'newPassword' => 'required|string|min:8',
        ])->after(function ($validator) use ($request) {
            if ($request->input('newPassword') !== $request->input('confirmPassword')) {
                $validator->errors()->add('newPassword', 'The new password and confirmation password do not match.');
            }
            if (Hash::check($request->input('newPassword'), Auth::user()->password)) {
                $validator->errors()->add('newPassword', 'The new password cannot be the same as the current password.');
            }
            if (strlen($request->input('newPassword')) < 8) {
                $validator->errors()->add('newPassword', 'The new password must be at least 8 characters long.');
            }
        });
        if ($validator->fails()) {
            return redirect()->back()->with('error', $validator->errors()->first())->withInput();
        }

        // Check if the old password is correct
        if (!Hash::check($request->input('currentPassword'), Auth::user()->password)) {
            return redirect()->back()->with('error', 'Old password is incorrect.')->withInput();
        }

        // Update the password
        $user = Auth::user();
        $user->password = Hash::make($request->input('newPassword'));
        $user->save();

        return redirect()->back()->with('success', 'Password updated successfully!');
    }


    /**
     * Update the account avatar.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */

    public function accountAvatar(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->with('error', $validator->errors()->first())->withInput();
        }

        // Handle the file upload
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('adminAssets/images/avatars'), $filename);

            // Update the user's avatar in the database
            $user = Auth::user();

            if ($user->profile_image) {
                // Delete the old avatar if it exists
                $oldAvatarPath = public_path('adminAssets/images/avatars/' . $user->profile_image);

                if (file_exists($oldAvatarPath)) {
                    unlink($oldAvatarPath);
                }
            }

            $user->profile_image = $filename;
            $user->save();

            return redirect()->back()->with('success', 'Avatar updated successfully!');
        }

        return redirect()->back()->with('error', 'Failed to update avatar.');
    }
}
