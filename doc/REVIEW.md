public function updatePool(Request $request, $minerId)
{
    $miner = Miner::find($minerId);
    $miner->pool_url = $request->pool_url;
    $miner->worker = $request->worker;
    $miner->save();
    return back();
}

/**
* The issues with this code:
* No input validation
* Missing ownership authorization,users can modify other users miners
* Find will retun null if the miner does not exists, which will throw an error 
* Missing audit log to track the pool changes
* Below is the fixed version
*/

public function updatePool(Request $request, $minerId)
{
    $miner = Miner::findOrFail($minerId);

    //i would create pool policy class for this
    Gate::authorize('updatePool', $miner);


    //i would move the validation to seperated form request, now i leave it here
    // i would create new rule to validate the pool url

    $validated = $request->validate([
        'pool_url' => ['required', 'string', 'max:200', new ValidPoolUrl()],
        'worker' => ['required', 'string', 'max:100']
    ]);

    DB::transaction(function() use ($request, $miner, $validated){
        $oldPoolUrl = $miner->pool_url;
        $newPoolUrl = $validated['pool_url'];

        if ($validated['pool_url'] === $oldPoolUrl) {
            return;
        }

        $miner->pool_url = $newPoolUrl;
        $miner->worker = $validated['worker'];
        $miner->save();

        PoolChanges::create([
            'user_id' => $request->user()->id,
            'old_pool_url' => $oldPoolUrl,
            'new_pool_url' => $newPoolUrl,
            'ip_address' => $request->ip()
        ]);
    });

    return back();
}

#############################################################################
public function avatar(Request $request)
{
    $file = $request->file('avatar');
    $file->move(public_path('uploads'), $file->getClientOriginalName());
    return back();
}


/**
* The issues with this code:
*
* No input validation for the uploaded file. We need to validate the file type, * size and dimensions.
*
* The uploaded image could contain malicious code, so we need to sanitize the 
* image before storing it.
*
* The image is uploaded to the public path, which could allow PHP code execution * depending on the server configuration.
*
* Below is the fixed version
*/

public function avatar(Request $request)
{
    // I would move the validation to a separate form request 
    $request->validate([
        'avatar' => [
            'required',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
            'dimensions:max_width=2048,max_height=2048'
        ]
    ]);

    $user = $request->user();

    $file = $request->file('avatar');

    $content = file_get_contents($file->getRealPath());

    if ($content === false) {
        throw ValidationException::withMessages([
            'avatar' => 'The uploaded image could not be read.'
        ]);
    }

    $this->validateFileContent($content);

    // I would use Intervention Image to decode and recreate the image

    try {
        $image = Image::decodeBinary($content);

        $jpeg = $image
            ->cover(400, 400)
            ->encodeUsingFileExtension('jpg', quality: 90, strip: true)
            ->toString();
    } catch (DecoderException $e) {
        throw ValidationException::withMessages([
            'avatar' => 'Invalid image.'
        ]);
    }

    $path = 'avatars/'.Str::uuid()->toString().'.jpg';

    // Store the image in private storage instead of the public path

    if (! Storage::disk('avatars')->put($path, $jpeg)) {
        throw new RuntimeException('Unable to store the avatar image.');
    }

    $user->avatar_path = $path;

    $user->save();

    return back();
}

private function validateFileContent(string $content): void
{
    $marker = '/(?:<\?php|<\?=|<script)/i';

    if (preg_match($marker, $content) === 1) {
        throw ValidationException::withMessages([
            'avatar' => 'The uploaded image contains executable content.'
        ]);
    }
}