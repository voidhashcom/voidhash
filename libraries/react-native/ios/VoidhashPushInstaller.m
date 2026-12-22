#import <UIKit/UIKit.h>

/// Makes the Voidhash SDK listen to notifications in an app whose Info.plist sets
/// `VoidhashPushDelegate`, as the config plugin's `push` option does.
///
/// iOS reports the notification that started the app before any JavaScript runs, so this cannot
/// wait for the client. Launch notifications are posted once the app and its libraries set their own
/// delegates, which the SDK then passes everything on to, and before iOS reports the tap.
@interface VoidhashPushInstaller : NSObject
@end

@implementation VoidhashPushInstaller

+ (void)load {
  id enabled = [NSBundle.mainBundle objectForInfoDictionaryKey:@"VoidhashPushDelegate"];
  if (![enabled respondsToSelector:@selector(boolValue)] || ![enabled boolValue]) {
    return;
  }
  [NSNotificationCenter.defaultCenter
      addObserverForName:UIApplicationDidFinishLaunchingNotification
                  object:nil
                   queue:nil
              usingBlock:^(NSNotification *notification) {
                // The delegate is part of the Swift SDK, found by name so that this file needs no
                // generated header.
                Class delegate = NSClassFromString(@"VoidhashPushDelegate");
                SEL install = NSSelectorFromString(@"install");
                if ([delegate respondsToSelector:install]) {
                  void (*send)(id, SEL) = (void (*)(id, SEL))[delegate methodForSelector:install];
                  send(delegate, install);
                }
              }];
}

@end
