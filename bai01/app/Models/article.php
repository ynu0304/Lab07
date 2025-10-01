namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = ['title','slug','body'];
    // nếu muốn binding theo slug, uncomment:
    // public function getRouteKeyName() { return 'slug'; }
}
